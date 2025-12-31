<?php
namespace App\Exports;

use App\Models\Admin\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;

class UserGrowthExport implements FromArray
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
            ["Báo cáo tăng trưởng người dùng"],
            ["Khoảng thời gian", $this->start->format('d/m/Y') . ' - ' . $this->end->format('d/m/Y')],
            ["Loại thời gian", ucfirst($this->timeRange)],
            [],
            ['Tháng', 'Số lượng user mới']
        ];

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = User::where('role', 'user')
                         ->whereBetween('created_at', [$this->start, $this->end])
                         ->whereMonth('created_at', $month->month)
                         ->whereYear('created_at', $month->year)
                         ->count();

            $data[] = [$month->format('m/Y'), $count];
        }

        return $data;
    }
}
