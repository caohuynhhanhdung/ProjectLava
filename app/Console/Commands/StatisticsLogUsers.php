<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\CalendarEvent;
use App\Models\User;
use Carbon\Carbon;

class StatisticsLogUsers extends Command
{
    protected $signature = 'statistics:log-users {--date=}';

    protected $description = 'Snapshot daily progress statistics for each user';

    public function handle(): int
    {
        $logDate = $this->option('date')
            ? Carbon::parse($this->option('date'))->toDateString()
            : now()->subDay()->toDateString();

        $this->info("Chốt sổ cho ngày: {$logDate}");

        $userIds = User::pluck('id');

        foreach ($userIds as $userId) {
            // 1. Chỉ lấy những event có start_at thuộc ngày logDate
            $events = CalendarEvent::where('user_id', $userId)
                ->whereDate('start_at', $logDate)
                ->get();

            if ($events->isEmpty()) continue;

            // 2. Tính toán số liệu của RIÊNG ngày đó
            $projects = $events->where('source_type', 'project');
            $tasks    = $events->where('source_type', 'task');
            $todos    = $events->where('source_type', 'todo');

            // 3. Sử dụng updateOrInsert để nếu chạy lại lệnh này (khi cần fix data) nó sẽ ghi đè thay vì skip
            DB::table('statistics_logs_user')->updateOrInsert(
                ['user_id' => $userId, 'log_date' => $logDate],
                [
                    'total_events'             => $events->count(),
                    'completed_events'         => $events->where('status', 'done')->count(),
                    'total_project_events'     => $projects->count(),
                    'completed_project_events' => $projects->where('status', 'done')->count(),
                    'total_task_events'        => $tasks->count(),
                    'completed_task_events'    => $tasks->where('status', 'done')->count(),
                    'total_todo_events'        => $todos->count(),
                    'completed_todo_events'    => $todos->where('status', 'done')->count(),
                    'updated_at'               => now(),
                ]
            );
        }
        return Command::SUCCESS;
    }
}
