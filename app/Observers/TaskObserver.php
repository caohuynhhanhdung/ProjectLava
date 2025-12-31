<?php

namespace App\Observers;

use App\Models\Task;

class TaskObserver
{
    public function created(Task $task): void
    {
        $task->syncCalendar();
    }

    public function updated(Task $task): void
    {
        if ($task->shouldSyncCalendar()) {
            $task->syncCalendar();
        } else {
            $task->removeFromCalendar();
        }
    }

    public function deleted(Task $task): void
    {
        $task->removeFromCalendar();
    }

    public function restored(Task $task): void
    {
        $task->syncCalendar();
    }

    public function forceDeleted(Task $task): void
    {
        $task->removeFromCalendar();
    }
}
