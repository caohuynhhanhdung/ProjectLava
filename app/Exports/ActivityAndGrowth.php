<?php
namespace App\Exports;

use App\Models\Admin\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;

class ActivityAndGrowth implements FromArray
{
    protected $start;
    protected $end;
    protected $timeRange;

    public function __construct($start, $end, $timeRange)
    {
        $this->start     = $start;
        $this->end       = $end;
        $this->timeRange = $timeRange;
    }

    public function array(): array
    {
        $data = [
            ["Báo cáo hoạt động & tăng trưởng người dùng"],
            ["Khoảng thời gian", $this->start->format('d/m/Y') . ' - ' . $this->end->format('d/m/Y')],
            ["Loại thời gian", ucfirst($this->timeRange)],
            []
        ];

        // ===== Tăng trưởng user =====
        $data[] = ['Tăng trưởng người dùng'];
        $data[] = ['Tháng', 'Số lượng user mới'];

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = User::where('role', 'user')
                         ->whereBetween('created_at', [$this->start, $this->end])
                         ->whereMonth('created_at', $month->month)
                         ->whereYear('created_at', $month->year)
                         ->count();

            $data[] = [$month->format('m/Y'), $count];
        }

        $data[] = [];
        $data[] = ['Phân bố hoạt động', 'Số lượng', 'Tỉ lệ (%)'];

        $total = User::where('role', 'user')
                     ->whereBetween('created_at', [$this->start, $this->end])
                     ->count();

        $loggedIn = User::where('role', 'user')
                        ->whereBetween('created_at', [$this->start, $this->end])
                        ->whereNotNull('last_login_at')->count();

        $active = User::where('role', 'user')
                      ->whereBetween('created_at', [$this->start, $this->end])
                      ->where('is_active', true)->count();

        $inactive = User::where('role', 'user')
                        ->whereBetween('created_at', [$this->start, $this->end])
                        ->whereNull('last_login_at')->count();

        $blocked = User::where('role', 'user')
                       ->whereBetween('created_at', [$this->start, $this->end])
                       ->where('is_active', false)->count();

        $data[] = ['Đăng nhập', $loggedIn, $total ? round($loggedIn / $total * 100, 1) : 0];
        $data[] = ['Hoạt động', $active, $total ? round($active / $total * 100, 1) : 0];
        $data[] = ['Không hoạt động', $inactive, $total ? round($inactive / $total * 100, 1) : 0];
        $data[] = ['Bị khóa', $blocked, $total ? round($blocked / $total * 100, 1) : 0];

        return $data;
    }
}
