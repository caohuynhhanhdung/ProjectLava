<?php

// app/Http/Controllers/Admin/NotificationController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Notification;
use Illuminate\Http\Request;
use App\Models\Admin\User;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        if ($user->role === 'admin') {
            // Admin: chỉ thông báo admin (user_id = NULL)
            $notifications = Notification::whereNull('user_id')
                ->latest()
                ->limit(20)
                ->get();

            $unreadCount = Notification::whereNull('user_id')
                ->where('is_read', false)
                ->count();
        } else {
            // User: chỉ thông báo riêng của họ
            $notifications = Notification::where('user_id', $user->id)
                ->latest()
                ->limit(20)
                ->get();

            $unreadCount = Notification::where('user_id', $user->id)
                ->where('is_read', false)
                ->count();
        }

        return response()->json([
            'data' => $notifications,
            'unread' => $unreadCount,
        ]);
    }

    public function markRead(Notification $notification)
    {
        $notification->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        Notification::where('is_read', false)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();
        return response()->json(['success' => true]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
            'target'  => 'required|in:all,active,inactive',
            'type'    => 'required|in:success,warning,error',
        ]);

        // 🔍 LẤY DANH SÁCH USER
        $users = User::where('role', 'user');

        if ($request->target === 'active') {
            $users->where('is_active', true);
        }

        if ($request->target === 'inactive') {
            $users->where('is_active', false);
        }

        $users = $users->get();

        // 🎯 MAP ICON + COLOR
        $map = [
            'success' => ['ri-checkbox-circle-line', 'green'],
            'warning' => ['ri-error-warning-line', 'yellow'],
            'error'   => ['ri-close-circle-line', 'red'],
        ];

        [$icon, $color] = $map[$request->type];

        // 🚀 TẠO NOTIFICATION
        foreach ($users as $user) {
            // chỉ tạo thông báo cho user, không tạo cho admin
            if ($user->role !== 'admin') {
                Notification::create([
                    'type'    => 'user',
                    'title'   => $request->title,
                    'message' => $request->message,
                    'icon'    => $icon,
                    'color'   => $color,
                    'user_id' => $user->id,
                ]);
            }
        }

        return back()->with('success', 'Đã gửi thông báo thành công');
    }
}


