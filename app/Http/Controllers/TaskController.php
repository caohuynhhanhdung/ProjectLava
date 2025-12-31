<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Services\CalendarEventService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    // Danh sách công việc
    public function index(Request $request)
    {
        $projects = Project::where('user_id', Auth::id())

            // Đếm số task trùng tên search trong mỗi project
            ->withCount(['tasks as matched_tasks_count' => function ($q) use ($request) {
                if ($request->filled('search')) {
                    $q->where('title', 'like', '%' . $request->search . '%');
                }
            }])

            // Load task theo bộ lọc
            ->with(['tasks' => function ($q) use ($request) {

                if ($request->filled('priority') && $request->priority !== 'all') {
                    $q->where('priority', $request->priority);
                }

                if ($request->filled('status') && $request->status !== 'all') {
                    $q->where('status', $request->status);
                }

                if ($request->filled('search')) {
                    $q->where('title', 'like', '%' . $request->search . '%');
                }

                $q->orderByRaw('due_at IS NULL')
                    ->orderBy('due_at', 'asc')
                    ->orderBy('created_at', 'asc')
                    ->orderBy('status', 'asc');
            }])

            ->orderByDesc('matched_tasks_count')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('main.tasks.index', compact('projects'));
    }

    // Tạo task mới
    public function create(Request $request)
    {
        $projects = Project::where('user_id', Auth::id())->get();

        $selectedProject = $request->project_id;

        return view('main.tasks.create', compact('projects', 'selectedProject'));
    }

    // Lưu task mới tạo
    public function store(Request $request, CalendarEventService $calendar)
    {
        $validated = $request->validate([
            'project_id'  => 'required|exists:projects,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'due_at'      => 'nullable|date|after_or_equal:now',
        ]);

        // Project phải thuộc user
        Project::where('id', $validated['project_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use ($validated, $calendar) {
            $task = Task::create([
                ...$validated,
                'status' => 'todo',
            ]);

            if ($task->due_at) {
                $calendar->syncFromEventable($task);
            }
        });

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Đã tạo công việc mới');
    }


    // Chỉnh sửa task
    public function edit(Task $task)
    {
        if ($task->project->user_id !== Auth::id()) {
            abort(403);
        }

        $projects = Project::where('user_id', Auth::id())->get();

        return view('main.tasks.edit', compact('task', 'projects'));
    }

    // Cập nhật task
    public function update(Request $request, Task $task, CalendarEventService $calendar)
    {
        abort_if($task->project->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'project_id'  => 'required|exists:projects,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'status'      => 'required|in:todo,doing,pending,done',
            'due_at'      => 'nullable|date',
        ]);

        Project::where('id', $validated['project_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use ($task, $validated, $calendar) {

            $oldStatus = $task->status;
            $oldDueAt  = $task->due_at;

            /* ========= 1. UPDATE STATUS ========= */
            if ($validated['status'] === 'done' && $oldStatus !== 'done') {
                $task->markCompleted();
                $calendar->updateStatus($task);
            } elseif ($oldStatus === 'done' && $validated['status'] !== 'done') {
                $task->reopen($validated['status']);
                $calendar->updateStatus($task);
            } elseif ($oldStatus !== $validated['status']) {
                $task->update(['status' => $validated['status']]);
                $calendar->updateStatus($task);
            }

            /* ========= 2. UPDATE FIELD KHÁC ========= */
            $task->update(
                collect($validated)
                    ->except(['status'])
                    ->toArray()
            );

            /* ========= 3. SYNC CALENDAR (CHỈ KHI ĐỔI THỜI GIAN) ========= */
            if ($task->due_at !== $oldDueAt) {
                if ($task->due_at) {
                    $calendar->syncFromEventable($task);
                } else {
                    $calendar->deleteFromEventable($task);
                }
            }
        });

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Cập nhật công việc thành công');
    }

    // Hoàn thành nhanh + mở lại
    public function complete(Task $task, CalendarEventService $calendar)
    {
        abort_if($task->project->user_id !== Auth::id(), 403);

        DB::transaction(function () use ($task, $calendar) {
            $task->markComplete();
            $calendar->updateStatus($task);
        });

        return back();
    }

    public function reopen(Request $request, Task $task, CalendarEventService $calendar)
    {
        abort_if($task->project->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'status' => 'required|in:todo,doing,pending',
        ]);

        DB::transaction(function () use ($task, $validated, $calendar) {
            $task->reopen($validated['status']);
            $calendar->updateStatus($task);
        });

        return back();
    }

    // Xóa task
    public function destroy(Task $task, CalendarEventService $calendar)
    {
        abort_if($task->project->user_id !== Auth::id(), 403);

        DB::transaction(function () use ($task, $calendar) {
            $calendar->deleteFromEventable($task);
            $task->delete();
        });

        return back();
    }
}
