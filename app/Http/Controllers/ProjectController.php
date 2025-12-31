<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\CalendarEventService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /* 1. Danh sách + lọc */
    public function index(Request $request)
    {
        $query = Project::where('user_id', Auth::id());

        if ($request->filled('priority') && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $projects = $query
            ->orderByRaw('due_at IS NULL')
            ->orderBy('due_at')
            ->orderBy('created_at')
            ->get();

        return view('main.projects.index', compact('projects'));
    }

    /* 2. Form tạo mới */
    public function create()
    {
        return view('main.projects.create');
    }

    /* 3. Lưu project mới */
    public function store(Request $request, CalendarEventService $calendar)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'start_at'    => 'nullable|date',
            'due_at'      => 'nullable|date|after_or_equal:start_at',
        ]);

        DB::transaction(function () use ($validated, $calendar) {

            $project = Project::create([
                'user_id'     => Auth::id(),
                'name'        => $validated['name'],
                'description' => $validated['description'] ?? null,
                'priority'    => $validated['priority'],
                'status'      => 'todo',
                'start_at'    => $validated['start_at'] ?? null,
                'due_at'      => $validated['due_at'] ?? null,
            ]);

            if ($project->due_at) {
                $calendar->syncFromEventable($project);
            }
        });

        return redirect()
            ->route('projects.index')
            ->with('success', 'Đã tạo dự án mới');
    }

    /* 4. Form chỉnh sửa */
    public function edit($id)
    {
        $project = Project::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('main.projects.edit', compact('project'));
    }

    /* 5. Cập nhật project */
    public function update(Request $request, $id, CalendarEventService $calendar)
    {
        $project = Project::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'status'      => 'required|in:todo,doing,pending,done',
            'start_at'    => 'nullable|date',
            'due_at'      => 'nullable|date|after_or_equal:start_at',
        ]);

        DB::transaction(function () use ($project, $validated, $calendar) {

            $oldStatus = $project->status;
            $oldDueAt  = $project->due_at;
            $oldStart  = $project->start_at;

            /* ========= 1. UPDATE STATUS ========= */
            if ($validated['status'] === 'done' && $oldStatus !== 'done') {
                $project->markCompleted();
                $calendar->updateStatus($project);
            } elseif ($oldStatus === 'done' && $validated['status'] !== 'done') {
                $project->reopen($validated['status']);
                $calendar->updateStatus($project);
            } elseif ($oldStatus !== $validated['status']) {
                $project->update(['status' => $validated['status']]);
                $calendar->updateStatus($project);
            }

            /* ========= 2. UPDATE FIELD KHÁC ========= */
            $project->update(
                collect($validated)
                    ->except(['status'])
                    ->toArray()
            );

            /* ========= 3. SYNC CALENDAR (CHỈ KHI ĐỔI THỜI GIAN) ========= */
            if (
                $project->due_at !== $oldDueAt ||
                $project->start_at !== $oldStart
            ) {
                if ($project->due_at || $project->start_at) {
                    $calendar->syncFromEventable($project);
                } else {
                    $calendar->deleteFromEventable($project);
                }
            }
        });

        return redirect()
            ->route('projects.index')
            ->with('success', 'Đã cập nhật dự án');
    }


    /* 6. Xóa project */
    public function destroy(Project $project, CalendarEventService $calendar)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        DB::transaction(function () use ($project, $calendar) {

            // Xóa calendar event của TASK
            foreach ($project->tasks as $task) {
                $calendar->deleteFromEventable($task);
            }

            // Xóa calendar event của PROJECT
            $calendar->deleteFromEventable($project);

            // Xóa task
            $project->tasks()->delete();

            // Xóa project
            $project->delete();
        });

        return redirect()
            ->route('projects.index')
            ->with('success', 'Đã xóa dự án và các công việc liên quan');
    }
}
