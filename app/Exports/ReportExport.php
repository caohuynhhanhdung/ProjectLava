<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ReportExport implements WithMultipleSheets
{
    protected $presenter;
    protected $range;

    public function __construct($presenter, string $range)
    {
        $this->presenter = $presenter;
        $this->range = $range;
    }

    public function sheets(): array
    {
        return [
            new Sheets\OverviewSheet($this->presenter, $this->range),
            new Sheets\BreakdownSheet($this->presenter),
            new Sheets\ActivitySheet($this->presenter, $this->range),
        ];
    }
}
