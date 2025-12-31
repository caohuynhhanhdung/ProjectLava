<?php
// app/Http/Controllers/Admin/SystemSettingController.php 
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\TaskStatus;
use App\Models\Admin\PriorityLevel;
use App\Models\Admin\Notification;
use App\Models\Admin\ActivityLog;

class SystemSettingController extends Controller
{
    public function index()
    {
        return view('admin.settings', [
            'system_name'        => SystemSetting::getValue('system_name'),
            'system_description' => SystemSetting::getValue('system_description'),
            'timezone'           => SystemSetting::getValue('timezone', 'Asia/Ho_Chi_Minh'),
            'date_format'        => SystemSetting::getValue('date_format', 'DD/MM/YYYY'),
            'time_format'        => SystemSetting::getValue('time_format', '24h'),
            'adminEmail'         => Auth::user()->email,
            'statuses'           => TaskStatus::all(),
            'levels'             => PriorityLevel::orderBy('level')->get(),

            // ===== notification stats (SỐ LIỆU THỰC) =====
            // ===== notification stats (CHỈ TÍNH USER) =====
            'totalSent' => Notification::where('type', 'user')
                ->whereHas('user', fn($q) => $q->where('role', 'user'))
                ->count(),

            'totalReceived' => Notification::where('type', 'user')
                ->whereHas('user', fn($q) => $q->where('role', 'user'))
                ->count(),

            'totalRead' => Notification::where('type', 'user')
                ->where('is_read', true)
                ->whereHas('user', fn($q) => $q->where('role', 'user'))
                ->count(),

            'is_maintenance' => SystemSetting::getValue('is_maintenance', '0'),
            'maintenance_message' => SystemSetting::getValue('maintenance_message', 'Hệ thống đang bảo trì...'),
        ]);
    }

    // ===== BẢO TRÌ ==== //
    public function toggleMaintenance(Request $request)
    {
        $currentStatus = SystemSetting::getValue('is_maintenance', '0');
        $newStatus = ($currentStatus == '1') ? '0' : '1';

        SystemSetting::setValue('is_maintenance', $newStatus);
        SystemSetting::setValue('maintenance_message', $request->message);

        return response()->json([
            'success' => true,
            'status' => $newStatus
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'system_name'        => 'required|string|max:255',
            'system_description' => 'nullable|string',
            'timezone'           => 'required|string',
            'date_format'        => 'required|string',
            'time_format'        => 'required|string',
        ]);

        // ===== Lưu cài đặt =====
        SystemSetting::setValue('system_name', $request->system_name);
        SystemSetting::setValue('system_description', $request->system_description);
        SystemSetting::setValue('timezone', $request->timezone);
        SystemSetting::setValue('date_format', $request->date_format);
        SystemSetting::setValue('time_format', $request->time_format);

        // ===== Ghi hoạt động vào ActivityLog =====
        \App\Models\Admin\ActivityLog::create([
            'user_name' => 'Admin',
            'action'    => 'Cập nhật cài đặt',
            'icon'      => 'ri-settings-3-line',
            'color'     => 'gray',
        ]);

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Đã lưu cài đặt hệ thống');
    }
}
