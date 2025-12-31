<?php

namespace App\Services\Report;

use App\Models\CalendarEvent;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportQuery
{
    /* =======================================================
     | PUBLIC API
     ======================================================= */

    /**
     * Lấy CalendarEvent theo user + range
     */
    public function getCalendarEvents(
        int $userId,
        string $range
    ): Collection {
        [$from, $to] = $this->resolveRange($range);

        return CalendarEvent::where('user_id', $userId)
            ->whereBetween('start_at', [$from, $to])
            ->orderBy('start_at')
            ->get();
    }

    /**
     * Lấy statistics_logs_user theo user + range
     */
    // Trong App\Services\Report\ReportQuery.php

    public function getStatisticsLogs(int $userId, string $range): Collection
    {
        [$from, $to] = $this->resolveRange($range);

        return DB::table('statistics_logs_user')
            ->where('user_id', $userId)
            ->whereBetween('log_date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('log_date')
            ->get();
    }

    /* =======================================================
     | INTERNAL HELPERS
     ======================================================= */

    /**
     * Resolve date range
     */
    protected function resolveRange(string $range): array
    {
        return match ($range) {
            'week'  => $this->weekRange(),
            'month' => $this->monthRange(),
            default => throw new \InvalidArgumentException('Invalid report range'),
        };
    }

    protected function weekRange(): array
    {
        return [
            Carbon::now()->startOfDay()->subDays(6),
            Carbon::now()->endOfDay(),
        ];
    }

    protected function monthRange(): array
    {
        return [
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth(),
        ];
    }
}
