<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CalendarEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        echo "Đang khởi tạo User và dữ liệu mẫu...\n";

        // 1. Tạo hoặc cập nhật User2 với ID = 4
        $user = User::updateOrCreate(
            ['email' => 'user2@gmail.com'],
            [
                'id' => 4,
                'name' => 'User2',
                'password' => Hash::make('user222'),
                'phone' => '0919876543',
                'role' => 'user',
                'is_active' => true,
            ]
        );

        $userId = $user->id;

        // Làm sạch dữ liệu cũ của user này
        CalendarEvent::where('user_id', $userId)->delete();
        DB::table('statistics_logs_user')->where('user_id', $userId)->delete();

        // Thiết lập khoảng thời gian: Từ 01/12/2025 đến 05/01/2026
        $start = Carbon::create(2025, 12, 1);
        $end = Carbon::create(2026, 1, 5);

        while ($start <= $end) {
            $dateStr = $start->toDateString();

            $numEvents = rand(4, 10);

            for ($i = 0; $i < $numEvents; $i++) {
                $status = (rand(1, 100) <= rand(60, 90)) ? 'done' : 'pending';

                CalendarEvent::create([
                    'user_id' => $userId,
                    'title' => "Công việc mẫu " . ($i + 1),
                    'source_type' => ['project', 'task', 'todo'][rand(0, 2)],
                    'source_id'   => rand(1000, 9999),
                    'status' => $status,
                    'start_at' => $dateStr . ' ' . rand(8, 17) . ':00:00',
                    'end_at' => $dateStr . ' 18:00:00',
                ]);
            }

            Artisan::call('statistics:log-users', [
                '--date' => $dateStr
            ]);

            $start->addDay();
        }

        echo "Hoàn thành! Bạn có thể đăng nhập bằng: user2@gmail.com / user222\n";
    }
}
