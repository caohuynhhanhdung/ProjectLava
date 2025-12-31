<?php

namespace App\Services;

use App\Models\GoogleAccount;
use Google\Client as GoogleClient;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Illuminate\Support\Facades\Log;

class GoogleCalendarService
{
    protected GoogleClient $client;
    protected Calendar $calendar;
    protected GoogleAccount $googleAccount;

    public function __construct(GoogleAccount $googleAccount)
    {
        $this->googleAccount = $googleAccount;

        $this->client = new GoogleClient();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        //$this->client->setRedirectUri(config('services.google.redirect'));
        //$this->client->setAccessType('offline');
        //$this->client->setPrompt('consent');

        $this->client->setScopes([
            Calendar::CALENDAR_EVENTS,
        ]);

        $this->client->setAccessToken([
            'access_token' => $this->googleAccount->access_token,
            'expires_in'   => $this->googleAccount->token_expires_at
                ? $this->googleAccount->token_expires_at->diffInSeconds(now())
                : 3600,
        ]);

        // Nếu token hết hạn → refresh
        if ($this->googleAccount->isTokenExpired()) {
            $this->refreshToken();
        }

        $this->calendar = new Calendar($this->client);
    }

    /**
     * Refresh access token bằng refresh_token
     */
    protected function refreshToken(): void
    {
        if (!$this->googleAccount->refresh_token) {
            throw new \RuntimeException('Google refresh_token not found.');
        }

        try {
            $newToken = $this->client->fetchAccessTokenWithRefreshToken(
                $this->googleAccount->refresh_token
            );
        } catch (\Throwable $e) {
            Log::error('Google token refresh failed', [
                'user_id' => $this->googleAccount->user_id,
                'error' => $e->getMessage(),
            ]);

            throw new \RuntimeException('Google authorization expired.');
        }

        if (isset($newToken['access_token'])) {
            $this->googleAccount->update([
                'access_token'      => $newToken['access_token'],
                'token_expires_at'  => now()->addSeconds($newToken['expires_in'] ?? 3600),
            ]);

            $this->client->setAccessToken($newToken['access_token']);
        } else {
            Log::error('Failed to refresh Google token', $newToken);
            throw new \RuntimeException('Failed to refresh Google access token.');
        }
    }

    /**
     * Tạo Event mới trên Google Calendar
     */
    public function createEvent(array $data): string
    {
        $event = new Event($data);

        $createdEvent = $this->calendar->events->insert(
            'primary',
            $event
        );

        return $createdEvent->getId();
    }

    /**
     * Update Event trên Google Calendar
     * Nếu không tồn tại (404) → tạo mới
     */
    public function updateEvent(string $googleEventId, array $data): string
    {
        try {
            $event = new Event($data);

            $updatedEvent = $this->calendar->events->update(
                'primary',
                $googleEventId,
                $event
            );

            return $updatedEvent->getId();
        } catch (\Google\Service\Exception $e) {
            if ($e->getCode() === 404) {
                // Event bị xóa thủ công bên Google → tạo mới
                return $this->createEvent($data);
            }

            throw $e;
        }
    }

    /**
     * Xóa Event trên Google Calendar
     * (chỉ gọi khi user xóa event bên web)
     */
    public function deleteEvent(string $googleEventId): void
    {
        try {
            $this->calendar->events->delete(
                'primary',
                $googleEventId
            );
        } catch (\Google\Service\Exception $e) {
            // 404 → coi như đã xóa, bỏ qua
            if ($e->getCode() !== 404) {
                throw $e;
            }
        }
    }
}
