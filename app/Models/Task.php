<?php

namespace App\Models;

use App\Traits\HasCalendarEvent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;
    use HasCalendarEvent;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'image',
        'priority',
        'status',
        'start_at',
        'due_at',
        'completed_at',
    ];

    protected $casts = [
        'start_at'     => 'datetime',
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
            throw new \LogicException('Only completed tasks can be reopened');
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

    /* Task thuộc về Project */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
