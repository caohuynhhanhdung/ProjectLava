<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\GoogleCalendarService;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DeleteGoogleEvent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected User $user;
    protected string $googleEventId;

    public function __construct(User $user, string $googleEventId)
    {
        $this->user = $user;
        $this->googleEventId = $googleEventId;
    }

    public function handle(): void
    {
        $googleAccount = $this->user->googleAccount;

        // 1. Chưa kết nối Google → bỏ qua
        if (!$googleAccount || !$googleAccount->is_connected) {
            return;
        }

        $service = new GoogleCalendarService($googleAccount);

        // 2. Gọi xóa event trên Google
        $service->deleteEvent($this->googleEventId);
    }
}
