<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\CalendarEvent;
use App\Services\GoogleCalendarService;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncAllEventsToGoogle implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected User $user;
    protected string $syncMode;

    public function __construct(User $user, string $syncMode = 'today')
    {
        $this->user = $user;
        $this->syncMode = $syncMode;
    }

    public function handle(): void
    {
        $googleAccount = $this->user->googleAccount;

        if (!$googleAccount || !$googleAccount->is_connected) {
            return;
        }

        $service = new GoogleCalendarService($googleAccount);

        $query = CalendarEvent::where('user_id', $this->user->id);

        if ($this->syncMode === 'today') {
            $query->where(function ($q) {
                $q->whereNull('end_at')
                    ->orWhere('end_at', '>=', now());
            });
        }

        foreach ($query->get() as $event) {
            $payload = $this->mapToGoogleEvent($event);

            try {
                if ($event->google_event_id) {
                    $googleEventId = $service->updateEvent(
                        $event->google_event_id,
                        $payload
                    );
                } else {
                    $googleEventId = $service->createEvent($payload);
                }
            } catch (\Google\Service\Exception $e) {
                if ($e->getCode() === 404) {
                    $googleEventId = $service->createEvent($payload);
                } else {
                    \Log::error('Google Calendar sync failed', [
                        'user_id' => $this->user->id,
                        'calendar_event_id' => $event->id,
                        'error' => $e->getMessage(),
                    ]);
                    throw $e;
                }
            }

            if ($googleEventId !== $event->google_event_id) {
                $event->update(['google_event_id' => $googleEventId]);
            }
        }
    }

    protected function mapToGoogleEvent(CalendarEvent $event): array
    {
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
