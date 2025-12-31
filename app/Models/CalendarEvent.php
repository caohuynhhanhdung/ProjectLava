<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarEvent extends Model
{
    protected $fillable = [
        'user_id',

        'source_type',
        'source_id',

        'start_at',
        'end_at',

        'google_event_id',
        'is_synced',

        'title',
        'status',
        'priority',
    ];

    protected $casts = [
        'start_at'     => 'datetime',
        'end_at'       => 'datetime',
        'completed_at' => 'datetime',
        'is_synced'    => 'boolean',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // NGHIỆP VỤ

    //Đánh dấu đã sync Google Calendar
    public function markSynced(string $googleEventId): void
    {
        $this->update([
            'google_event_id' => $googleEventId,
            'is_synced'       => true,
        ]);
    }

    //Hủy liên kết Google Calendar
    public function markUnsynced(): void
    {
        $this->update([
            'google_event_id' => null,
            'is_synced'       => false,
        ]);
    }

    // Kiểm tra event kéo dài (multi-day / multi-hour)
    public function isRange(): bool
    {
        return $this->end_at !== null
            && $this->end_at->greaterThan($this->start_at);
    }

    // Kiểm tra event có quá hạn không
    public function isOverdue(): bool
    {
        if ($this->status === 'done') {
            return false;
        }

        $compareAt = $this->end_at ?? $this->start_at;

        return now()->gt($compareAt);
    }
}
