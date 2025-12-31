<?php

namespace App\Observers;

use App\Models\Project;

class ProjectObserver
{
    public function created(Project $project): void
    {
        $project->syncCalendar();
    }

    public function updated(Project $project): void
    {
        if ($project->shouldSyncCalendar()) {
            $project->syncCalendar();
        } else {
            $project->removeFromCalendar();
        }
    }

    public function deleted(Project $project): void
    {
        // 1. Xóa event của chính project
        $project->removeFromCalendar();

        // 2. Xóa event của các task thuộc project
        $project->tasks()
            ->withTrashed() // nếu dùng SoftDeletes
            ->get()
            ->each(function ($task) {
                $task->removeFromCalendar();
            });
    }

    public function restored(Project $project): void
    {
        // 1. Restore các task
        $project->tasks()
            ->withTrashed()
            ->restore();

        // 2. Sync lại calendar cho project
        $project->syncCalendar();

        // 3. Sync lại calendar cho task
        $project->tasks->each(function ($task) {
            $task->syncCalendar();
        });
    }

    public function forceDeleted(Project $project): void
    {
        $project->removeFromCalendar();
    }
}
