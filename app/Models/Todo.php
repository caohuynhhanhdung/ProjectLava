<?php

namespace App\Models;

use App\Traits\HasCalendarEvent;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasCalendarEvent;

    protected $fillable = [
        'title',
        'status',
        'priority',
        'due_at',
        'completed_at',
        'user_id'
    ];

    protected $casts = [
        'due_at'       => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function markCompleted()
    {
        $this->update([
            'status' => 'done',
            'completed_at' => now(),
        ]);
    }

    public function reopen(string $status)
    {
        if ($this->status !== 'done') {
            throw new \LogicException('Only completed todos can be reopened');
        }

        if (!in_array($status, ['todo', 'doing', 'pending'])) {
            throw new \InvalidArgumentException('Invalid target status');
        }

        $this->update([
            'status' => $status,
            'completed_at' => null,
        ]);
    }

    public function isOverdue(): bool
    {
        return $this->due_at
            && now()->gt($this->due_at)
            && $this->status !== 'done';
    }

    public function calendarEvents()
    {
        return $this->morphMany(
            \App\Models\CalendarEvent::class,
            'eventable'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
