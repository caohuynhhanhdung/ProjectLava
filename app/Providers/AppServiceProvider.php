<?php

namespace App\Providers;

use App\Models\Task;
use App\Models\Todo;
use App\Models\Project;
use App\Models\CalendarEvent;

use App\Models\Admin\SystemSetting;

use App\Observers\CalendarEventObserver;
use App\Observers\TaskObserver;
use App\Observers\TodoObserver;
use App\Observers\ProjectObserver;

use App\Observers\CalendarReportObserver;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Task::observe(TaskObserver::class);
        Todo::observe(TodoObserver::class);
        Project::observe(ProjectObserver::class);
        CalendarEvent::observe(CalendarEventObserver::class);
        CalendarEvent::observe(CalendarReportObserver::class);

        if (Schema::hasTable('system_settings')) {

            // Lấy cấu hình, nếu chưa set thì lấy giá trị mặc định
            $systemName = SystemSetting::getValue('system_name', 'Pocket Planner');
            $systemDesc = SystemSetting::getValue('system_description', 'Nền tảng quản lý dự án toàn diện giúp bạn tổ chức công việc, theo dõi tiến độ và biến ý tưởng thành hiện thực');

            // Chia sẻ biến sang TOÀN BỘ các file blade
            View::share('global_system_name', $systemName);
            View::share('global_system_desc', $systemDesc);
        } else {
            // Giá trị mặc định phòng hờ
            View::share('global_system_name', 'Pocket Planner');
            View::share('global_system_desc', 'Nền tảng quản lý dự án toàn diện giúp bạn tổ chức công việc, theo dõi tiến độ và biến ý tưởng thành hiện thực');
        }
    }
}
