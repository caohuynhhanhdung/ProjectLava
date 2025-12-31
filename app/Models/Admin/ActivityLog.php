<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    // ===== Thêm fillable =====
    protected $fillable = [
        'user_name',
        'action',
        'icon',
        'color',
    ];
}
