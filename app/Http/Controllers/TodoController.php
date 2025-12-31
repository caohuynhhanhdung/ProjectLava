<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Services\CalendarEventService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TodoController extends Controller
{
    /**
     * Danh sách todo
     */
    public function index(Request $request)
    {
        $query = Todo::where('user_id', Auth::id());

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $todos = $query
            ->orderByRaw('due_at IS NULL')
            ->orderBy('due_at', 'asc')
            ->orderBy('priority', 'asc')
            ->orderBy('created_at', 'asc')
            ->get()
            ->groupBy('status');

        return view('main.todos.index', compact('todos'));
    }

    /**
     * Form tạo mới
     */
    public function create()
    {
        return view('main.todos.create');
    }

    /**
     * Lưu todo
     */
    public function store(Request $request, CalendarEventService $calendar)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'due_at'   => 'nullable|date',
        ]);

        DB::transaction(function () use ($validated, $calendar) {

            $todo = Todo::create([
                ...$validated,
                'user_id' => Auth::id(),
                'status'  => 'todo',
            ]);

            if ($todo->due_at) {
                $calendar->syncFromEventable($todo);
            }
        });

        return redirect()
            ->route('todos.index')
            ->with('success', 'Đã tạo việc cần làm');
    }

    /**
     * Form chỉnh sửa
     */
    public function edit(Todo $todo)
    {
        abort_if($todo->user_id !== Auth::id(), 403);

        return view('main.todos.edit', compact('todo'));
    }

    /**
     * Cập nhật todo
     */
    public function update(
        Request $request,
        Todo $todo,
        CalendarEventService $calendar
    ) {
        abort_if($todo->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'status'   => 'required|in:todo,doing,pending,done',
            'due_at'   => 'nullable|date',
        ]);

        DB::transaction(function () use ($todo, $validated, $calendar) {

            $oldStatus = $todo->status;
            $oldDueAt  = $todo->due_at;

            /* ========= 1. UPDATE STATUS ========= */
            if ($validated['status'] === 'done' && $oldStatus !== 'done') {
                $todo->markCompleted();
                $calendar->updateStatus($todo);
            } elseif ($oldStatus === 'done' && $validated['status'] !== 'done') {
                $todo->reopen($validated['status']);
                $calendar->updateStatus($todo);
            } elseif ($oldStatus !== $validated['status']) {
                $todo->update(['status' => $validated['status']]);
                $calendar->updateStatus($todo);
            }

            /* ========= 2. UPDATE FIELD KHÁC ========= */
            $todo->update(
                collect($validated)
                    ->except(['status'])
                    ->toArray()
            );

            /* ========= 3. SYNC CALENDAR (CHỈ KHI ĐỔI THỜI GIAN) ========= */
            if ($todo->due_at !== $oldDueAt) {
                if ($todo->due_at) {
                    $calendar->syncFromEventable($todo);
                } else {
                    $calendar->deleteFromEventable($todo);
                }
            }
        });

        return redirect()
            ->route('todos.index')
            ->with('success', 'Đã cập nhật việc cần làm');
    }

    /**
     * Hoàn thành nhanh
     */
    public function complete(Todo $todo, CalendarEventService $calendar)
    {
        abort_if($todo->user_id !== Auth::id(), 403);

        DB::transaction(function () use ($todo, $calendar) {
            $todo->markCompleted();
            $calendar->updateStatus($todo);
        });

        return back();
    }

    /**
     * Mở lại todo
     */
    public function reopen(
        Request $request,
        Todo $todo,
        CalendarEventService $calendar
    ) {
        abort_if($todo->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'status' => 'required|in:todo,doing,pending',
        ]);

        DB::transaction(function () use ($todo, $validated, $calendar) {
            $todo->reopen($validated['status']);
            $calendar->updateStatus($todo);
        });

        return back();
    }

    /**
     * Xóa todo
     */
    public function destroy(Todo $todo, CalendarEventService $calendar)
    {
        abort_if($todo->user_id !== Auth::id(), 403);

        DB::transaction(function () use ($todo, $calendar) {
            $calendar->deleteFromEventable($todo);
            $todo->delete();
        });

        return redirect()
            ->back()
            ->with('success', 'Đã xóa việc cần làm');
    }
}
