<?php

namespace App\Observers;

use App\Models\Todo;

class TodoObserver
{
    public function created(Todo $todo): void
    {
        $todo->syncCalendar();
    }

    public function updated(Todo $todo): void
    {
        if ($todo->shouldSyncCalendar()) {
            $todo->syncCalendar();
        } else {
            $todo->removeFromCalendar();
        }
    }

    public function deleted(Todo $todo): void
    {
        $todo->removeFromCalendar();
    }

    public function restored(Todo $todo): void
    {
        $todo->syncCalendar();
    }

    public function forceDeleted(Todo $todo): void
    {
        $todo->removeFromCalendar();
    }
}
