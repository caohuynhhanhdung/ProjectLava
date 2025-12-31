<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\UserExport;
use App\Exports\UserGrowthExport;
use App\Exports\UserActivityExport;
use App\Exports\ActivityAndGrowth;
use App\Exports\SystemReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Admin\User;
use App\Models\Admin\ReportLog; // <-- Bổ sung
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    // ===================== DASHBOARD BÁO CÁO =====================
    public function index()
    {
        // Tổng số user (không tính admin)
        $totalUsers = User::where('role', 'user')->count();

        // ====== TĂNG TRƯỞNG USER TRONG 12 THÁNG ======
        $userGrowth = [];
        $maxValue = 1;

        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = User::where('role', 'user')
                         ->whereMonth('created_at', $month->month)
                         ->whereYear('created_at', $month->year)
                         ->count();

            $userGrowth[] = [
                "month" => $month->format('m/Y'),
                "count" => $count
            ];

            if ($count > $maxValue) $maxValue = $count;
        }

        // ====== PHÂN BỐ HOẠT ĐỘNG ======
        $loginCount = User::where('role', 'user')
                          ->whereNotNull('last_login_at')
                          ->count();

        $activeCount = User::where('role', 'user')
                           ->where('is_active', true)
                           ->count();

        $inactiveCount = User::where('role', 'user')
                             ->whereNull('last_login_at')
                             ->count();

        $blockedCount = User::where('role', 'user')
                            ->where('is_active', false)
                            ->count();

        // ====== STAT CŨ (vẫn dùng) ======
        $currentMonthUsers = User::where('role', 'user')
                                 ->whereMonth('created_at', now()->month)
                                 ->whereYear('created_at', now()->year)
                                 ->count();

        $lastMonthUsers = User::where('role', 'user')
                              ->whereMonth('created_at', now()->subMonth()->month)
                              ->whereYear('created_at', now()->subMonth()->year)
                              ->count();

        $growthPercent = $lastMonthUsers == 0
            ? 100
            : round((($currentMonthUsers - $lastMonthUsers) / $lastMonthUsers) * 100, 1);

        $activeToday = User::where('role', 'user')
                           ->whereDate('last_login_at', today())
                           ->count();

        $blockedUsers = $blockedCount;

        // ====== TỈ LỆ ======
        $percentLogin    = $totalUsers > 0 ? round($loginCount / $totalUsers * 100, 1) : 0;
        $percentActive   = $totalUsers > 0 ? round($activeCount / $totalUsers * 100, 1) : 0;
        $percentInactive = $totalUsers > 0 ? round($inactiveCount / $totalUsers * 100, 1) : 0;
        $percentBlocked  = $totalUsers > 0 ? round($blockedCount / $totalUsers * 100, 1) : 0;

        // ====== BÁO CÁO ĐÃ TẠO ======
        $reportLogs = ReportLog::orderByDesc('created_at')->get();

        return view('admin.reports', compact(
            'totalUsers',
            'currentMonthUsers',
            'lastMonthUsers',
            'growthPercent',
            'activeToday',
            'blockedUsers',
            'userGrowth',
            'maxValue',
            'loginCount',
            'activeCount',
            'inactiveCount',
            'blockedCount',
            'percentLogin',
            'percentActive',
            'percentInactive',
            'percentBlocked',
            'reportLogs' // <-- Bổ sung
        ));
    }

    // ===================== EXPORT BÁO CÁO NGƯỜI DÙNG =====================
    public function exportUsers(Request $request)
    {
        [$start, $end] = $this->getDateRange($request);
        $timeRange = $request->time_range ?? 'month';

        return Excel::download(new UserExport($start, $end, $timeRange), 'user-list.xlsx');
    }

    // ===================== EXPORT TĂNG TRƯỞNG USER =====================
    public function exportUserGrowth(Request $request)
    {
        [$start, $end] = $this->getDateRange($request);
        $timeRange = $request->time_range ?? 'month';

        return Excel::download(new UserGrowthExport($start, $end, $timeRange), 'user-growth-12-months.xlsx');
    }

    // ===================== EXPORT PHÂN BỐ HOẠT ĐỘNG =====================
    public function exportActivity(Request $request)
    {
        [$start, $end] = $this->getDateRange($request);
        $timeRange = $request->time_range ?? 'month';

        return Excel::download(new UserActivityExport($start, $end, $timeRange), 'user-activity-report.xlsx');
    }

    // ===================== EXPORT HỆ THỐNG =====================
    public function exportSystem(Request $request)
    {
        [$start, $end] = $this->getDateRange($request);
        $timeRange = $request->time_range ?? 'month';

        return Excel::download(new SystemReportExport($start, $end, $timeRange), 'system-report.xlsx');
    }

    // ===================== HỖ TRỢ LẤY KHOẢNG THỜI GIAN =====================
    private function getDateRange(Request $request): array
    {
        $range = $request->time_range ?? 'month';

        switch ($range) {
            case 'day':
                return [now()->startOfDay(), now()->endOfDay()];
            case 'week':
                return [now()->startOfWeek(), now()->endOfWeek()];
            case 'month':
                return [now()->startOfMonth(), now()->endOfMonth()];
            case 'quarter':
                return [now()->firstOfQuarter(), now()->lastOfQuarter()];
            case 'year':
                return [now()->startOfYear(), now()->endOfYear()];
            case 'custom':
                return [
                    $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : null,
                    $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : null,
                ];
            default:
                return [null, null];
        }
    }

    // ===================== TẠO BÁO CÁO THEO FORM =====================
    public function generate(Request $request)
    {
        // Validate các lựa chọn
        $request->validate([
            'time_range' => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'format'     => 'required|in:excel,pdf,csv',
        ]);

        $start = Carbon::parse($request->start_date)->startOfDay();
        $end   = Carbon::parse($request->end_date)->endOfDay();

        // Kiểm tra khoảng thời gian không quá 12 tháng
        if ($start->diffInMonths($end) > 12) {
            return back()->with('error', 'Khoảng thời gian không được vượt quá 12 tháng.');
        }

        $type   = $request->report_type ?? 'users';
        $format = $request->format;

        // Tên file report
        $label = match($type) {
            'users'    => 'user-list',
            'activity' => 'user-activity',
            'system'   => 'system-report',
            default    => 'report'
        };

        $fileName = $label . '_' . $start->format('d-m-Y') . '.xlsx';


        // Export
        $export = match($type) {
            'users'    => new UserExport($start, $end, $request->time_range),
            'activity' => new ActivityAndGrowth($start, $end, $request->time_range),
            'system'   => new SystemReportExport($start, $end, $request->time_range),
        };

        // Lưu report vào storage
        $path = 'reports/' . $fileName;
        Excel::store($export, $path, 'public');

        // Lưu thông tin vào database
        ReportLog::create([
            'name'        => $fileName,
            'description' => 'Báo cáo loại: ' . $type,
            'format'      => $format,
            'path'        => $path,
            'created_by'  => optional(Auth::user())->name ?? 'Admin',
        ]);

        log_activity(
            'Tạo báo cáo thống kê',
            'ri-file-chart-line',
            'orange'
        );

        // Tải file về
        return Excel::download($export, $fileName);
    }

    // ===================== DOWNLOAD REPORT =====================
    public function download($id)
    {
        $report = ReportLog::findOrFail($id);

        if (!Storage::disk('public')->exists($report->path)) {
            return back()->with('error', 'File báo cáo không tồn tại.');
        }

        $fullPath = Storage::disk('public')->path($report->path);

        return response()->download(
            $fullPath,
            $report->name
        );
    }

    // ===================== DELETE REPORT =====================
    public function destroy($id)
    {
        $report = ReportLog::findOrFail($id);

        if (Storage::disk('public')->exists($report->path)) {
            Storage::disk('public')->delete($report->path);
        }

        $report->delete();

        return back()->with('success', 'Báo cáo đã được xóa.');
    }
}
