<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusPrioritySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed cho bảng task_statuses
        DB::table('task_statuses')->truncate();
        DB::table('task_statuses')->insert([
            [
                'name' => 'Todo',
                'color' => 'yellow',
                'description' => 'Mới tạo, chưa làm',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Doing',
                'color' => 'blue',
                'description' => 'Đang làm',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Pending',
                'color' => 'red',
                'description' => 'Đang chờ (dừng)',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Done',
                'color' => 'green',
                'description' => 'Đã hoàn thành',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // 2. Seed cho bảng priority_levels
        DB::table('priority_levels')->truncate();
        DB::table('priority_levels')->insert([
            [
                'name' => 'Low',
                'color' => 'green',
                'level' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Medium',
                'color' => 'yellow',
                'level' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'High',
                'color' => 'red',
                'level' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
