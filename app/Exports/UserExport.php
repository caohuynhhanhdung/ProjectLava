<?php
namespace App\Exports;

use App\Models\Admin\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;

class UserExport implements FromArray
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
            ["Báo cáo người dùng"],
            ["Khoảng thời gian", $this->start->format('d/m/Y') . ' - ' . $this->end->format('d/m/Y')],
            ["Loại thời gian", ucfirst($this->timeRange)],
            [],
            ['ID', 'Tên', 'Email', 'Số điện thoại', 'Trạng thái', 'Ngày tạo']
        ];

        $users = User::where('role', 'user')
                     ->whereBetween('created_at', [$this->start, $this->end])
                     ->orderBy('created_at')
                     ->get();

        foreach ($users as $user) {
            $data[] = [
                $user->id,
                $user->name,
                $user->email,
                $user->phone ?? '-',
                $user->is_active ? 'Active' : 'Blocked',
                $user->created_at->format('d/m/Y H:i')
            ];
        }

        return $data;
    }
}
