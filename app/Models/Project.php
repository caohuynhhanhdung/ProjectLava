<?php

namespace App\Models;

use App\Traits\HasCalendarEvent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Task;

class Project extends Model
{
    use SoftDeletes;
    use HasCalendarEvent;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'image',
        'priority',
        'start_at',
        'due_at',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'start_at'     => 'datetime',
        'due_at'       => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function markCompleted(): void
    {
        if ($this->status === 'done') {
            return;
        }

        $this->update([
            'status' => 'done',
            'completed_at' => now(),
        ]);
    }

    public function reopen(string $status): void
    {
        if ($this->status !== 'done') {
            throw new \LogicException('Only completed projects can be reopened');
        }

        if (!in_array($status, ['todo', 'doing', 'pending'], true)) {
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

    public function shouldSyncCalendar(): bool
    {
        return !is_null($this->due_at);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
