<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TrashController extends Controller
{
    public function index()
    {
        $projects = Project::onlyTrashed()
            ->where('user_id', Auth::id())
            ->get();

        $tasks = Task::onlyTrashed()
            ->whereHas('project', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->get();

        return view('main.trash', compact('projects', 'tasks'));
    }

    public function restoreProject($id)
    {
        $project = Project::onlyTrashed()
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // restore project
        $project->restore();

        // restore toàn bộ task thuộc project
        Task::onlyTrashed()
            ->where('project_id', $project->id)
            ->restore();

        return redirect()
            ->back()
            ->with('success', 'Đã khôi phục dự án');
    }

    public function restoreTask($id)
    {
        $task = Task::onlyTrashed()
            ->where('id', $id)
            ->whereHas('project', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->firstOrFail();

        $task->restore();

        return redirect()
            ->back()
            ->with('success', 'Đã khôi phục công việc');
    }
}
