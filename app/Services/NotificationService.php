<?php 

// app/Services/NotificationService.php
namespace App\Services;

use App\Models\Admin\Notification;

class NotificationService
{
    public static function create(array $data): Notification
    {
        return Notification::create([
            'type'    => $data['type'],
            'title'   => $data['title'],
            'message' => $data['message'] ?? null,
            'icon'    => $data['icon'] ?? 'ri-notification-3-line',
            'color'   => $data['color'] ?? 'blue',
            'user_id' => $data['user_id'] ?? null,
        ]);
    }
}
