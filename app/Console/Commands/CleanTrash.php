<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Project;
use App\Models\Task;
use Carbon\Carbon;

class CleanTrash extends Command
{
    protected $signature = 'trash:clean';
    protected $description = 'Xóa vĩnh viễn project và task đã bị xóa hơn 30 ngày';

    public function handle()
    {
        $threshold = Carbon::now()->subDays(30);

        // Xóa vĩnh viễn task
        Task::onlyTrashed()
            ->where('deleted_at', '<=', $threshold)
            ->forceDelete();

        // Xóa vĩnh viễn project
        Project::onlyTrashed()
            ->where('deleted_at', '<=', $threshold)
            ->forceDelete();

        $this->info('Đã dọn thùng rác');
    }
}
