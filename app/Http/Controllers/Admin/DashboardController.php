<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Admin\User;
use App\Models\Admin\ErrorReport;
use App\Models\Admin\BackupLog;
use App\Models\Admin\ActivityLog; // thêm dòng này

class DashboardController extends Controller
{
    public function index()
    {
        // Tổng user (role = user)
        $totalUsers = User::where('role','user')->count();

        // User đang hoạt động
        $activeUsers = User::where('role','user')
                            ->where('is_active', true)
                            ->count();

        // User bị khóa
        $lockedUsers = User::where('role','user')
                            ->where('is_active', false)
                            ->count();

        // Lỗi chưa xử lý
        $systemErrors = ErrorReport::whereNull('resolved_at')->count();

        // Backup mới nhất
        $lastBackup = BackupLog::orderBy('backup_time','desc')->first();

        // Lấy 5 hoạt động gần nhất
        $activities = ActivityLog::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'lockedUsers',
            'systemErrors',
            'lastBackup',
            'activities'  // thêm biến này
        ));
    }
}

