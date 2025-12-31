<?php

namespace App\Jobs;

use App\Models\CalendarEvent;
use App\Services\GoogleCalendarService;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncSingleEventToGoogle implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected CalendarEvent $event;

    public function __construct(CalendarEvent $event)
    {
        $this->event = $event;
    }

    public function handle(): void
    {
        $user = $this->event->user;
        $googleAccount = $user?->googleAccount;

        // Không sync nếu chưa kết nối
        if (!$googleAccount || !$googleAccount->is_connected) {
            return;
        }

        $service = new GoogleCalendarService($googleAccount);

        $payload = $this->mapToGoogleEvent($this->event);

        if ($this->event->google_event_id) {
            // Update
            $googleEventId = $service->updateEvent(
                $this->event->google_event_id,
                $payload
            );
        } else {
            // Create
            $googleEventId = $service->createEvent($payload);
        }

        // Lưu lại ID nếu mới
        if ($googleEventId !== $this->event->google_event_id) {
            $this->event->updateQuietly([
                'google_event_id' => $googleEventId,
            ]);
        }
    }

    /**
     * Chuẩn hóa CalendarEvent → Google Event
     */
    protected function mapToGoogleEvent(CalendarEvent $event): array
    {
        // All-day event
        if ($event->is_all_day ?? false) {
            return [
                'summary' => $event->title,
                'description' => $event->description,
                'start' => [
                    'date' => $event->start_at->toDateString(),
                ],
                'end' => [
                    'date' => $event->end_at
                        ? $event->end_at->toDateString()
                        : $event->start_at->copy()->addDay()->toDateString(),
                ],
            ];
        }

        // Event có giờ
        return [
            'summary' => $event->title,
            'description' => $event->description,
            'start' => [
                'dateTime' => $event->start_at->toRfc3339String(),
                'timeZone' => config('app.timezone'),
            ],
            'end' => [
                'dateTime' => $event->end_at
                    ? $event->end_at->toRfc3339String()
                    : $event->start_at->copy()->addHour()->toRfc3339String(),
                'timeZone' => config('app.timezone'),
            ],
        ];
    }
}
