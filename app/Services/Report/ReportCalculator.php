<?php

namespace App\Services\Report;

use Illuminate\Support\Collection;

class ReportCalculator
{
    /**
     * Hàm tính toán chính: Chấp nhận Collection các dòng Log (đã bao gồm log thật và log tạm ngày hôm nay)
     */
    public function calculate(Collection $logs, Collection $previousLogs): array
    {
        // 1. Tính toán kỳ hiện tại (Sử dụng sum trực tiếp trên các cột của bảng Log)
        $total = $logs->sum('total_events');
        $completed = $logs->sum('completed_events');
        $currentRate = $total > 0 ? round($completed / $total, 4) : 0;

        // 2. Tính toán kỳ trước để so sánh delta
        $prevTotal = $previousLogs->sum('total_events');
        $prevCompleted = $previousLogs->sum('completed_events');
        $previousRate = $prevTotal > 0 ? round($prevCompleted / $prevTotal, 4) : 0;

        // 3. Phân rã theo Source Type (Lấy từ các cột chuyên biệt trong DB log)
        $bySourceType = [
            'project' => [
                'total'     => (int)$logs->sum('total_project_events'),
                'completed' => (int)$logs->sum('completed_project_events'),
            ],
            'task' => [
                'total'     => (int)$logs->sum('total_task_events'),
                'completed' => (int)$logs->sum('completed_task_events'),
            ],
            'todo' => [
                'total'     => (int)$logs->sum('total_todo_events'),
                'completed' => (int)$logs->sum('completed_todo_events'),
            ],
        ];

        return [
            'total_events'     => (int)$total,
            'completed_events' => (int)$completed,
            'completion_rate'  => (float)$currentRate,
            'by_date'          => $this->formatLogsByDate($logs),
            'by_source_type'   => $bySourceType,
            'comparison'       => $this->compare($currentRate, $previousRate),
        ];
    }

    /**
     * Chuyển đổi Collection Logs thành mảng có key là ngày để vẽ biểu đồ
     */
    protected function formatLogsByDate(Collection $logs): array
    {
        return $logs->keyBy('log_date')->map(function ($log) {
            return [
                'total'     => (int)$log->total_events,
                'completed' => (int)$log->completed_events,
            ];
        })->toArray();
    }

    /**
     * So sánh hiệu suất giữa 2 kỳ
     */
    protected function compare(float $current, float $previous): array
    {
        $delta = round(($current - $previous) * 100, 1);

        if ($delta >= 10) {
            $trend   = 'up';
            $message = '✨ Hiệu suất tăng rõ rệt';
        } elseif ($delta <= -10) {
            $trend   = 'down';
            $message = '😐 Hiệu suất giảm mất rồi';
        } else {
            $trend   = 'stable';
            $message = '💛 Hiệu suất đang ổn định';
        }

        return [
            'current_rate'  => round($current * 100, 1),
            'previous_rate' => round($previous * 100, 1),
            'delta'         => $delta,
            'trend'         => $trend,
            'message'       => $message,
        ];
    }
}
