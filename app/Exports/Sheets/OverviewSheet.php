<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OverviewSheet implements FromArray, WithStyles, WithTitle
{
    protected $presenter;
    protected $range;

    public function __construct($presenter, string $range)
    {
        $this->presenter = $presenter;
        $this->range = $range;
    }

    public function array(): array
    {
        $summary = $this->presenter->summary();

        $total     = $summary['total_events'];
        $completed = $summary['completed_events'];
        $pending   = $total - $completed;

        return [
            ['BÁO CÁO TIẾN ĐỘ'],
            ['Khoảng thời gian', $summary['range_label']],
            [],
            ['Tổng số sự kiện', $total],
            ['Đã hoàn thành', $completed],
            ['Chưa hoàn thành', $pending],
            ['Tỷ lệ hoàn thành', $summary['completion_rate'] . '%'],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:B1');

        return [
            1 => [
                'font' => ['bold' => true, 'size' => 16],
                'alignment' => ['horizontal' => 'center'],
            ],
            4 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Tổng quan';
    }
}
