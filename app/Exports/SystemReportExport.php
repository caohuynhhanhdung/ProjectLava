<?php

namespace App\Exports;

use App\Models\Admin\ErrorReport;
use App\Models\Admin\Report;
use Maatwebsite\Excel\Concerns\FromArray;

class SystemReportExport implements FromArray
{
    protected $start;
    protected $end;
    protected $timeRange;

    public function __construct($start, $end, $timeRange = null)
    {
        $this->start     = $start;
        $this->end       = $end;
        $this->timeRange = $timeRange;
    }

    public function array(): array
    {
        $data = [
            ['BÁO CÁO HỆ THỐNG'],
            ['Khoảng thời gian', $this->start->format('d/m/Y') . ' - ' . $this->end->format('d/m/Y')],
            ['Loại thời gian', ucfirst($this->timeRange ?? 'Tùy chọn')],
            [],
            [
                'Loại',
                'ID',
                'Tiêu đề',
                'Danh mục',
                'Mức độ',
                'Tình trạng',
                'Người báo cáo',
                'Thời gian tạo',
            ]
        ];

        // ===== LỖI HỆ THỐNG =====
        $errors = ErrorReport::with('user')
            ->when($this->start && $this->end, function ($q) {
                $q->whereBetween('created_at', [$this->start, $this->end]);
            })
            ->orderByDesc('created_at')
            ->get();

        foreach ($errors as $e) {
            $data[] = [
                'Lỗi hệ thống',
                $e->id,
                $e->title,
                $e->category,
                $e->level,
                $e->status,
                $e->user->name ?? 'Unknown',
                $e->created_at->format('d/m/Y H:i'),
            ];
        }

        // ===== BÁO CÁO KHÁC (nếu có) =====
        $reports = Report::when($this->start && $this->end, function ($q) {
            $q->whereBetween('created_at', [$this->start, $this->end]);
        })
        ->orderByDesc('created_at')
        ->get();

        foreach ($reports as $r) {
            $data[] = [
                'Báo cáo hệ thống',
                $r->id,
                $r->name ?? $r->file_path,
                '-',
                '-',
                '-',
                $r->created_by ?? 'System',
                $r->created_at->format('d/m/Y H:i'),
            ];
        }

        return $data;
    }
}
