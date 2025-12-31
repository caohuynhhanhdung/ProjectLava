<?php

namespace App\Services\Report;

use Carbon\Carbon;

class ReportPresenter
{
    protected array $data;
    protected string $range;
    protected array $sourceTypes = ['todo', 'task', 'project'];

    public function __construct(array $calculatedData, string $range = 'month')
    {
        $this->data  = $calculatedData;
        $this->range = $range;
    }

    /**
     * Data cho Blade view
     */
    public function forView(): array
    {
        $summary = $this->summary();

        return [
            'summary'      => $summary,
            'cards'        => $this->cards($summary),
            'activity'     => $this->activity(),
            'achievements' => $this->achievements($summary),
            //'by_source_type' => $this->formatBySourceType($this->data['by_source_type'])
            'breakdown'    => $this->breakdownBySource(),
            'chart'        => $this->chart(),
            'comparison'   => $this->comparison(),
        ];
    }

    protected function rangeLabel(): string
    {
        return match ($this->range) {
            'week'  => 'Tuần',
            'month' => 'Tháng',
            default => strtoupper($this->range),
        };
    }

    protected function sourceTypeLabel(string $type): string
    {
        return match ($type) {
            'todo'    => 'Việc cần làm',
            'task'    => 'Công việc',
            'project' => 'Dự án',
            default   => strtoupper($type),
        };
    }

    /* ================= SUMMARY ================= */

    public function summary(): array
    {
        return [
            'total_events'     => $this->data['total_events'],
            'completed_events' => $this->data['completed_events'],
            'completion_rate'  => round($this->data['completion_rate'] * 100, 1),
            'range_label'      => $this->rangeLabel(),
        ];
    }

    /* ================= STAT CARDS ================= */

    protected function cards(array $summary): array
    {
        return [
            [
                'key'   => 'project',
                'label' => 'Tổng sự kiện',
                'value' => $summary['total_events'],
            ],
            [
                'key'   => 'task',
                'label' => 'Đã hoàn thành',
                'value' => $summary['completed_events'],
            ],
            [
                'key'   => 'todo',
                'label' => 'Chưa hoàn thành',
                'value' => $summary['total_events'] - $summary['completed_events'],
            ],
            [
                'key'   => 'idea',
                'label' => 'Tỉ lệ hoàn thành',
                'value' => $summary['completion_rate'] . '%',
            ],
        ];
    }

    /* ================= BREAKDOWN ================= */

    protected function breakdownBySource(): array
    {
        return collect($this->sourceTypes)
            ->mapWithKeys(function ($type) {
                $row = $this->data['by_source_type'][$type] ?? [
                    'total'     => 0,
                    'completed' => 0,
                ];

                $total     = $row['total'];
                $completed = $row['completed'];

                return [
                    $type => [
                        'source_type' => $type,
                        'label'       => $this->sourceTypeLabel($type),
                        'total'       => $total,
                        'completed'   => $completed,
                        'percent'     => $total > 0
                            ? round($completed / $total * 100)
                            : 0,
                    ],
                ];
            })
            ->toArray();
    }

    /* ================= ACTIVITY ================= */

    protected function byDateMap(): array
    {
        return $this->data['by_date'];
    }

    protected function activity(): array
    {
        return $this->range === 'month'
            ? $this->activityByWeek()
            : $this->activityByDate();
    }

    protected function activityByWeek(): array
    {
        $byDate = $this->byDateMap();

        $start = now()->startOfMonth()->startOfWeek();
        $end   = now()->endOfMonth()->endOfWeek();

        $weeks = [];

        for ($date = $start->copy(); $date->lte($end); $date->addWeek()) {

            $weekStart = $date->copy();
            $weekEnd   = $date->copy()->endOfWeek();

            $total = 0;
            $completed = 0;

            // duyệt từng ngày trong tuần
            for ($d = $weekStart->copy(); $d->lte($weekEnd); $d->addDay()) {
                $key = $d->format('Y-m-d');

                if (isset($byDate[$key])) {
                    $total     += $byDate[$key]['total'];
                    $completed += $byDate[$key]['completed'];
                }
            }

            $weeks[] = [
                'label'     => $weekStart->format('d/m') . ' - ' . $weekEnd->format('d/m'),
                'total'     => $total,
                'completed' => $completed,
                'percent'   => $total > 0
                    ? round($completed / $total * 100)
                    : 0,
            ];
        }

        return $weeks;
    }

    protected function activityByDate(): array
    {
        $byDate = $this->byDateMap();

        $start = now()->startOfWeek(); // Thứ 2
        $end   = now()->endOfWeek();   // CN

        $rows = [];

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {

            $key = $date->format('Y-m-d');
            $row = $byDate[$key] ?? ['total' => 0, 'completed' => 0];

            $total = $row['total'];
            $completed = $row['completed'];

            $rows[] = [
                'label'     => $date->format('d/m'),
                'total'     => $total,
                'completed' => $completed,
                'percent'   => $total > 0
                    ? round($completed / $total * 100)
                    : 0,
            ];
        }

        return $rows;
    }

    /* ================= ACHIEVEMENTS ================= */

    protected function achievements(array $summary): array
    {
        $list = [];

        if ($summary['completion_rate'] >= 80) {
            $list[] = [
                'icon'  => '🔥',
                'text'  => 'Duy trì hiệu suất cao',
            ];
        }

        if ($summary['completed_events'] >= 5) {
            $list[] = [
                'icon'  => '🏆',
                'text'  => 'Hoàn thành nhiều việc',
            ];
        }

        return $list;
    }

    /* ================= CHART (PIE) ================= */

    protected function chart(): array
    {
        $results = [];
        $sum = $this->data['total_events'];
        if ($sum === 0) return [];

        // Danh sách các loại cần hiển thị trên biểu đồ
        $types = [
            'project' => ['label' => 'Dự án', 'color' => '#A797FF'],
            'task'    => ['label' => 'Công việc', 'color' => '#7ED0F7'],
            'todo'    => ['label' => 'Việc cần làm', 'color' => '#FFDD83'],
        ];

        $totalCompleted = 0;
        foreach ($types as $key => $config) {
            $val = $this->data['by_source_type'][$key]['completed'] ?? 0;
            $totalCompleted += $val;
            $results[] = [
                'label' => $config['label'],
                'value' => round($val / $sum * 100, 1),
                'color' => $config['color']
            ];
        }

        // Phần còn lại là Pending
        $pending = max($sum - $totalCompleted, 0);
        array_unshift($results, [
            'label' => 'Chưa xong',
            'value' => round($pending / $sum * 100, 1),
            'color' => '#FF8F8F'
        ]);

        return $results;
    }

    /* ================= COMPARE ================== */
    protected function comparison(): array
    {
        $c = $this->data['comparison'];

        return [
            'current'  => $c['current_rate'],
            'previous' => $c['previous_rate'],
            'delta'    => $c['delta'],
            'trend'    => $c['trend'],
            'message'  => $c['message'],
        ];
    }
}
