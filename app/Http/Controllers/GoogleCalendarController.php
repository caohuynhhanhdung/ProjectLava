<?php

namespace App\Http\Controllers;

use App\Models\GoogleAccount;
use App\Jobs\SyncAllEventsToGoogle;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Carbon\Carbon;

class GoogleCalendarController extends Controller
{
    /**
     * Redirect user to Google OAuth
     */
    public function redirect(Request $request)
    {
        // Lưu lựa chọn sync ban đầu (today | all)
        session([
            'google_sync_mode' => $request->get('sync', 'today')
        ]);

        return Socialite::driver('google')
            ->scopes([
                'https://www.googleapis.com/auth/calendar.events',
            ])
            ->with([
                'access_type' => 'offline',
                'prompt'      => 'consent',
            ])
            ->redirect();
    }

    /**
     * Google OAuth callback
     */
    public function callback()
    {
        $user = Auth::user();

        $googleUser = Socialite::driver('google')->stateless()->user();

        $expiresIn = $googleUser->expiresIn ?? 3600;

        $existingAccount = GoogleAccount::where('user_id', $user->id)->first();

        GoogleAccount::updateOrCreate(
            ['user_id' => $user->id],
            [
                'google_email'     => $googleUser->email ?? null,
                'google_id'        => $googleUser->id ?? null,
                'access_token'     => $googleUser->token,
                'refresh_token'    => $googleUser->refreshToken
                    ?? optional($existingAccount)->refresh_token,
                'token_expires_at' => now()->addSeconds($expiresIn),
                'is_connected'     => true,
                'connected_at'     => $existingAccount->connected_at ?? now(),
                'disconnected_at'  => null,
            ]
        );

        $syncMode = session()->pull('google_sync_mode', 'today');

        SyncAllEventsToGoogle::dispatch($user, $syncMode);

        return redirect()
            ->route('calendar.index')
            ->with('success', 'Đã kết nối Google Calendar. Đang đồng bộ dữ liệu...');
    }

    /**
     * Disconnect Google Calendar
     */
    public function disconnect()
    {
        $account = GoogleAccount::where('user_id', Auth::id())->first();

        if ($account) {
            $account->update([
                'is_connected'    => false,
                'disconnected_at' => now(),
                'access_token'    => '',
            ]);

            $account->user
                ->calendarEvents()
                ->where('is_synced', true)
                ->update([
                    'is_synced'       => false,
                    'google_event_id' => null,
                ]);
        }

        return back()->with(
            'success',
            'Đã ngắt kết nối Google Calendar. Các sự kiện đã đồng bộ vẫn được giữ lại.'
        );
    }
}
