<?php

namespace App\Observers;

use App\Models\CalendarEvent;
use App\Jobs\SyncSingleEventToGoogle;
use App\Jobs\DeleteGoogleEvent;

class CalendarEventObserver
{
    /**
     * Khi tạo event
     */
    public function created(CalendarEvent $event): void
    {
        SyncSingleEventToGoogle::dispatch($event);
    }

    /**
     * Khi cập nhật event
     */
    public function updated(CalendarEvent $event): void
    {
        // Chỉ sync khi thay đổi nội dung liên quan lịch
        if ($event->wasChanged([
            'title',
            'description',
            'start_at',
            'end_at',
            'is_all_day',
        ])) {
            SyncSingleEventToGoogle::dispatch($event);
        }
    }

    /**
     * Khi xóa event
     */
    public function deleting(CalendarEvent $event): void
    {
        // Không có google_event_id → không cần làm gì
        if (!$event->google_event_id) {
            return;
        }

        // Lấy user TRƯỚC KHI XÓA
        $user = $event->user;

        if (!$user || !$user->googleAccount || !$user->googleAccount->is_connected) {
            return;
        }

        // Dispatch job xóa trên Google
        DeleteGoogleEvent::dispatch(
            $event->user,
            $event->google_event_id
        );
    }
}
