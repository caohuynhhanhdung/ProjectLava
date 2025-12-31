<?php

namespace App\Services;

use App\Models\CalendarEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

use Carbon\Carbon;

class CalendarEventService
{
    /* =======================================================
     | PUBLIC API – KHÔNG ĐỔI
     ======================================================= */

    /**
     * Sync lịch (TIME + TITLE + PRIORITY)
     * ❌ KHÔNG sync status
     * ❌ KHÔNG sync completed_at
     */
    public function syncFromEventable(Model $eventable): CalendarEvent
    {
        if (!$this->canSync($eventable)) {
            throw new \LogicException('Event must have start time');
        }

        [$type, $id] = $this->resolveSource($eventable);

        return CalendarEvent::updateOrCreate(
            [
                'source_type' => $type,
                'source_id'   => $id,
            ],
            [
                'user_id'   => $this->resolveUserId($eventable),
                'start_at'  => $this->resolveStartAt($eventable),
                'end_at'    => $this->resolveEndAt($eventable),
                'title'     => $this->resolveTitle($eventable),
                'priority'  => $eventable->priority ?? null,
                'is_synced' => false,
            ]
        );
    }

    /**
     * Update trạng thái (DONE / REOPEN)
     * ✔ Sync status
     * ✔ Set completed_at đúng 1 lần
     */
    public function updateStatus(Model $eventable): void
    {
        [$type, $id] = $this->resolveSource($eventable);

        $event = CalendarEvent::where('source_type', $type)
            ->where('source_id', $id)
            ->first();

        if (!$event) {
            return;
        }

        // DONE lần đầu
        if (
            $eventable->status === 'done' &&
            $event->completed_at === null
        ) {
            $event->update([
                'status'       => 'done',
                'completed_at' => $eventable->completed_at,
                'is_synced'    => false,
            ]);
            return;
        }

        // REOPEN / đổi trạng thái khác
        if ($event->status !== $eventable->status) {
            $event->update([
                'status'    => $eventable->status,
                'is_synced' => false,
            ]);
        }
    }

    /**
     * Xóa calendar event
     */
    public function deleteFromEventable(Model $eventable): void
    {
        [$type, $id] = $this->resolveSource($eventable);

        CalendarEvent::where('source_type', $type)
            ->where('source_id', $id)
            ->delete();
    }

    /* =======================================================
     | PRIVATE – RESOLVER (NỘI BỘ)
     ======================================================= */

    protected function canSync(Model $eventable): bool
    {
        return !empty($eventable->due_at)
            || !empty($eventable->start_at);
    }

    protected function resolveSource(Model $eventable): array
    {
        return match (true) {
            $eventable instanceof \App\Models\Task    => ['task', $eventable->id],
            $eventable instanceof \App\Models\Todo    => ['todo', $eventable->id],
            $eventable instanceof \App\Models\Project => ['project', $eventable->id],
            default => throw new \LogicException('Unsupported calendar source'),
        };
    }

    protected function resolveUserId(Model $eventable): int
    {
        if (isset($eventable->user_id)) {
            return $eventable->user_id;
        }

        if (method_exists($eventable, 'project') && $eventable->project) {
            return $eventable->project->user_id;
        }

        return Auth::id();
    }

    protected function resolveTitle(Model $eventable): string
    {
        return $eventable->title
            ?? $eventable->name
            ?? 'Untitled Event';
    }

    protected function resolveStartAt(Model $eventable): Carbon
    {
        return Carbon::parse(
            $eventable->due_at ?? $eventable->start_at
        );
    }

    protected function resolveEndAt(Model $eventable): Carbon
    {
        if (!empty($eventable->end_at)) {
            return Carbon::parse($eventable->end_at);
        }

        return $this->resolveStartAt($eventable)
            ->copy()
            ->addHour();
    }

    /* =======================================================
     | VIEW HELPERS
     ======================================================= */

    /**
     * Group by date (month view)
     */
    public function groupByDate($events)
    {
        return $events->groupBy(
            fn($e) => $e->start_at->toDateString()
        );
    }

    /**
     * Group by date + hour (day / week view)
     * Key format: Y-m-d H
     */
    public function groupByDateHour($events): array
    {
        $result = [];

        foreach ($events as $event) {
            $key = $event->start_at->format('Y-m-d H');
            $result[$key][] = $event;
        }

        return $result;
    }
}
