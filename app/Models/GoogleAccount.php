<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleAccount extends Model
{
    protected $fillable = [
        'user_id',
        'google_email',
        'google_id',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'is_connected',
        'connected_at',
        'disconnected_at',
    ];

    protected $casts = [
        'access_token' => 'encrypted',
        'refresh_token' => 'encrypted',
        'token_expires_at' => 'datetime',
        'is_connected'     => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Hàm kiểm tra token hết hạn chưa - trước 5 phút để an toàn
    public function isTokenExpired(): bool
    {
        if (!$this->token_expires_at) {
            return true;
        }
        // Nếu hiện tại + 5 phút >= thời điểm hết hạn → coi như hết hạn
        return now()
            ->addMinutes(5)
            ->greaterThanOrEqualTo($this->token_expires_at);
    }
}
