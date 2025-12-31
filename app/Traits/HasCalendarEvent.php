<?php

namespace App\Traits;

use App\Services\CalendarEventService;

trait HasCalendarEvent
{
    /**
     * Kiểm tra model có đủ điều kiện sync calendar không
     */
    public function shouldSyncCalendar(): bool
    {
        return !empty($this->due_at) || !empty($this->start_at);
    }

    /**
     * Sync hoặc update calendar event
     */
    public function syncCalendar(): void
    {
        if (!$this->shouldSyncCalendar()) {
            return;
        }

        app(CalendarEventService::class)
            ->syncFromEventable($this);
    }

    /**
     * Xóa calendar event tương ứng
     */
    public function removeFromCalendar(): void
    {
        app(CalendarEventService::class)
            ->deleteFromEventable($this);
    }
}
