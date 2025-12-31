<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ActivitySheet implements FromArray, WithStyles, WithTitle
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
        $viewData = $this->presenter->forView();
        $rows     = $viewData['activity'] ?? [];

        $title = $this->range === 'month'
            ? 'HOẠT ĐỘNG THEO TUẦN'
            : 'HOẠT ĐỘNG THEO NGÀY';

        $data = [
            [$title],
            [],
            ['Thời gian', 'Tổng sự kiện', 'Hoàn thành', 'Chưa hoàn thành', 'Tỷ lệ (%)'],
        ];

        foreach ($rows as $row) {
            $data[] = [
                $row['label'],
                $row['total'],
                $row['completed'],
                $row['total'] - $row['completed'],
                $row['percent'],
            ];
        }

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:E1');

        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => 'center'],
            ],
            3 => [
                'font' => ['bold' => true],
            ],
        ];
    }

    public function title(): string
    {
        return $this->range === 'month'
            ? 'Hoạt động theo tuần'
            : 'Hoạt động theo ngày';
    }
}
