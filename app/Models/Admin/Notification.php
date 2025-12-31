<?php

// app/Models/Notification.php
namespace App\Models\Admin;
use App\Models\Admin\User;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'type',
        'title',
        'message',
        'icon',
        'color',
        'is_read',
        'user_id'
    ];

    protected $casts = [
        'is_read' => 'boolean'
    ];

    // scope: chưa đọc
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

