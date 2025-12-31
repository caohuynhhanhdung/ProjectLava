<?php

namespace App\Services\Report;

use App\Models\CalendarEvent;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    protected ReportQuery $query;
    protected ReportCalculator $calculator;

    public function __construct(
        ReportQuery $query,
        ReportCalculator $calculator
    ) {
        $this->query = $query;
        $this->calculator = $calculator;
    }

    public function build(array $filters): array
    {
        $userId = $filters['user_id'];
        $range  = $filters['range'] ?? 'month';

        // 1. Lấy dữ liệu đã chốt sổ (từ quá khứ đến hôm qua)
        $logs = $this->query->getStatisticsLogs($userId, $range);

        // 2. Lấy dữ liệu Real-time của RIÊNG ngày hôm nay
        $todayLog = $this->getTodayLiveLog($userId);

        if ($todayLog) {
            $logs->push($todayLog);
        }
        $prevLogs = $this->getPreviousPeriodLogs($userId, $range);

        return $this->calculator->calculate($logs, $prevLogs);
    }

    /**
     * Tạo một dòng Log "giả lập" từ dữ liệu thực tế của ngày hôm nay
     */
    protected function getTodayLiveLog(int $userId): ?object
    {
        $todayEvents = CalendarEvent::where('user_id', $userId)
            ->whereDate('start_at', now()->toDateString())
            ->get();

        if ($todayEvents->isEmpty()) {
            return null;
        }

        $projects = $todayEvents->where('source_type', 'project');
        $tasks    = $todayEvents->where('source_type', 'task');
        $todos    = $todayEvents->where('source_type', 'todo');

        // Trả về một object có cấu trúc y hệt một dòng trong bảng statistics_logs_user
        return (object) [
            'log_date'                 => now()->toDateString(),
            'total_events'             => $todayEvents->count(),
            'completed_events'         => $todayEvents->where('status', 'done')->count(),
            'total_project_events'     => $projects->count(),
            'completed_project_events' => $projects->where('status', 'done')->count(),
            'total_task_events'        => $tasks->count(),
            'completed_task_events'    => $tasks->where('status', 'done')->count(),
            'total_todo_events'        => $todos->count(),
            'completed_todo_events'    => $todos->where('status', 'done')->count(),
        ];
    }

    /**
     * Lấy dữ liệu kỳ trước dựa trên range (Tuần trước / Tháng trước)
     */
    protected function getPreviousPeriodLogs(int $userId, string $range): Collection
    {
        $currentRange = ($range === 'week') ? 7 : now()->daysInMonth;

        $from = ($range === 'week')
            ? now()->subDays(6 + $currentRange)->toDateString()
            : now()->startOfMonth()->subMonth()->toDateString();

        $to = ($range === 'week')
            ? now()->subDays(7)->toDateString()
            : now()->startOfMonth()->subDay()->toDateString();

        return DB::table('statistics_logs_user')
            ->where('user_id', $userId)
            ->whereBetween('log_date', [$from, $to])
            ->get();
    }
}
