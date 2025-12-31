<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

if (!function_exists('log_activity')) {

    function log_activity(string $action, string $icon, string $color)
    {
        DB::table('admin_activity_logs')->insert([
            'user_id'    => Auth::id(),               // admin đang login
            'action'     => $action,                  // nội dung hành động
            'icon'       => $icon,                    // class icon
            'color'      => $color,                   // màu hiển thị
            'device'     => request()->userAgent(),   // trình duyệt + OS
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

}
