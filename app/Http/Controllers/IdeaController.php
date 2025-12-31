<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
{
    // Danh sách ý tưởng
    public function index(Request $request)
    {
        $ideas = Idea::where('user_id', Auth::id())

            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%');
            })

            ->when(
                $request->filled('status') && $request->status !== 'all',
                function ($q) use ($request) {
                    $q->where('status', $request->status);
                }
            )
            ->latest()
            ->get();

        return view('main.ideas.index', compact('ideas'));
    }

    // Ghi ý tưởng nhanh
    public function storeQuick(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        Idea::create([
            'user_id' => Auth::id(),
            'title'   => $request->title,
            'content' => $request->content,
            'status'  => 'draft',
        ]);

        return response()->json([
            'message' => 'Đã lưu ý tưởng 🎉'
        ]);
    }

    // Chỉnh sửa
    public function updateInline(Request $request, Idea $idea)
    {
        abort_if($idea->user_id !== Auth::id(), 403);

        $request->validate([
            'title'   => 'required|max:255',
            'content' => 'nullable',
        ]);

        $idea->update([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return response()->json([
            'message' => 'Đã cập nhật ý tưởng'
        ]);
    }

    // Chuyển đổi
    public function convert(Idea $idea)
    {
        abort_if($idea->user_id !== Auth::id(), 403);

        if ($idea->status === 'converted') {
            return redirect()
                ->route('ideas.index')
                ->with('error', 'Ý tưởng này đã được chuyển đổi');
        }

        $projects = Project::where('user_id', Auth::id())->get();

        return view('main.ideas.convert', compact('idea', 'projects'));
    }

    // Xử lý chuyển đổi
    public function handleConvert(Request $request, Idea $idea)
    {
        abort_if($idea->user_id !== Auth::id(), 403);

        if ($idea->isConverted()) {
            return back()->with('error', 'Ý tưởng đã được chuyển đổi');
        }

        $projectsCount = Project::where('user_id', Auth::id())->count();

        $validated = $request->validate([
            'type'       => 'required|in:task,project',
            'title'      => 'required|max:255',
            'content'    => 'nullable|string',
            'priority'   => 'required|in:low,medium,high',
            'due_at'     => 'nullable|date',
            'project_id' => 'nullable|integer',
        ]);

        if ($validated['type'] === 'task' && $projectsCount === 0) {
            return back()->with('error', 'Không thể tạo công việc khi chưa có dự án');
        }

        if ($validated['type'] === 'task') {

            $task = Task::create([
                'project_id'  => $validated['project_id'],
                'title'       => $validated['title'],
                'description' => $validated['content'],
                'priority'    => $validated['priority'],
                'status'      => 'todo',
                'due_at'      => $validated['due_at'] ?? null,
            ]);

            $idea->markConverted('task', $task->id);
        }

        if ($validated['type'] === 'project') {

            $project = Project::create([
                'user_id'     => Auth::id(),
                'name'        => $validated['title'],
                'description' => $validated['content'],
                'priority'    => $validated['priority'],
                'status'      => 'todo',
                'due_at'      => $validated['due_at'] ?? null,
            ]);

            $idea->markConverted('project', $project->id);
        }

        return redirect()
            ->route('ideas.index')
            ->with('success', 'Đã chuyển đổi ý tưởng thành công 🎉');
    }


    // Xóa idea
    public function destroy(Idea $idea)
    {
        if ($idea->user_id !== Auth::id()) {
            abort(403);
        }

        $idea->delete();

        return redirect()
            ->route('ideas.index')
            ->with('success', 'Đã xóa ý tưởng');
    }
}
