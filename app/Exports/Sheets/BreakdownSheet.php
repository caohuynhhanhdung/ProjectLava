<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BreakdownSheet implements FromArray, WithStyles, WithTitle
{
    protected $presenter;

    public function __construct($presenter)
    {
        $this->presenter = $presenter;
    }

    public function array(): array
    {
        $viewData = $this->presenter->forView();
        $rows     = $viewData['breakdown'] ?? [];

        $data = [
            ['PHÂN TÍCH THEO LOẠI SỰ KIỆN'],
            [],
            ['Loại', 'Tổng', 'Hoàn thành', 'Chưa hoàn thành', 'Tỷ lệ (%)'],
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
        return 'Theo loại công việc';
    }
}
