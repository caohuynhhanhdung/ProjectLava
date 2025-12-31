@extends('layout.app')

@section('title', 'Báo cáo tiến độ')

@section('content')
<div class="container-fluid">

    @php
    /* ================= MAP MÀU (GIỐNG HOME) ================= */
    $uiMap = [
    'project' => [
    'icon' => 'bi bi-folder ',
    'card' => '#c2faecff',
    'bar' => '#a797ffff',
    'label' => 'Dự án',
    ],
    'task' => [
    'icon' => 'bi bi-briefcase ',
    'card' => '#95ffe4',
    'bar' => '#7ed0f7ff',
    'label'=> 'Công việc',
    ],
    'todo' => [
    'icon' => 'bi bi-check2-square ',
    'card' => '#71ffdb',
    'bar' => '#f7cc56ff',
    'label'=> 'Việc cần làm',
    ],
    'idea' => [
    'icon' => 'bi bi-lightbulb',
    'card' => '#59f6d4ff',
    'bar' => '#f7cc56ff',
    'label'=> 'Ý tưởng mới',
    ],
    ];
    @endphp

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fs-3 fw-bold mb-1">Báo cáo tiến độ</h4>
            <p class="text-muted mb-0">
                Theo dõi hiệu suất làm việc theo thời gian
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <form method="GET" class="mb-0">
                <select name="range"
                    class="form-select form-select-sm w-auto"
                    onchange="this.form.submit()">
                    <option value="week" {{ $range=='week' ? 'selected':'' }}>Xem tuần này</option>
                    <option value="month" {{ $range=='month' ? 'selected':'' }}>Xem tháng này</option>
                </select>
            </form>

            <a href="{{ route('reports.export', ['range' => $range]) }}"
                class="btn btn-down btn-sm">
                <i class="bi bi-download"></i> Tải về báo cáo
            </a>
        </div>
    </div>

    {{-- STAT CARDS --}}
    <div class="row g-4 mb-4">
        @foreach($cards as $c)
        @php $ui = $uiMap[$c['key']] ?? []; @endphp
        <div class="col-6 col-md-3">
            <div class="stat-card"
                style="background-color: {{ $ui['card'] ?? '' }}">
                <div class="fs-3 fw-bold">{{ $c['value'] }}</div>
                <div class="small fw-semibold">{{ $c['label'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- BREAKDOWN + ACTIVITY + ACHIEVEMENT --}}
    <div class="row g-4 mb-4">

        {{-- BREAKDOWN --}}
        <div class="col-md-4">
            <div class="home-card h-100">
                <h6 class="fw-bold mb-3">
                    Danh sách chi tiết
                </h6>

                @foreach($breakdown as $row)
                @php $ui = $uiMap[$row['source_type']] ?? []; @endphp
                <div class='break-card'>
                    <div class="fw-bold mb-1 small {{ $ui['icon'] ?? '' }}">
                        {{ $ui['label'] ?? strtoupper($row['source_type']) }}
                    </div>

                    <div class="small text-muted mb-2">
                        Hoàn thành {{ $row['completed'] }} / {{ $row['total'] }} • {{ $row['percent'] }}%
                    </div>

                    <div class="progress" style="height:6px">
                        <div class="progress-bar"
                            style="width: {{ $row['percent'] }}%; background-color: {{ $ui['bar'] ?? '#18bfb0' }}">
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>

        {{-- ACTIVITY --}}
        <div class="col-md-4">
            <div class="home-card h-100">
                <h6 class="fw-bold mb-3">
                    Hoạt động {{ $range=='week' ? 'trong tuần' : 'trong tháng' }}
                </h6>

                @foreach($activity as $row)
                <div class="mb-2 ac-card">
                    <div class="d-flex justify-content-between small fw-semibold">
                        <span>{{ $row['label'] }}</span>
                        <span class="text-muted">{{ $row['percent'] }}%</span>
                    </div>
                    <div class="progress" style="height:6px">
                        <div class="progress-bar"
                            style="width: {{ $row['percent'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ACHIEVEMENTS --}}
        <div class="col-md-4">
            <div class="home-card h-100">
                <h6 class="fw-bold mb-3">Thành tích đạt được</h6>

                @forelse($achievements as $a)
                <div class="ac-card d-flex gap-2 mb-3">
                    <span class="badge">
                        {{ $a['icon'] }}
                    </span>
                    <div class="fw-medium">{{ $a['text'] }}</div>
                </div>
                @empty
                <p class="text-muted fst-italic">
                    Hãy tạo nên những thành tích nổi bật!
                </p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- COMPARE + CHART + LEGEND --}}
    <div class="row g-4 mb-4">
        {{-- COMPARE --}}
        <div class="col-md-3 side-card d-flex">
            <div class="w-100 d-flex flex-column justify-content-center">
                <div class="d-flex justify-content-between small mb-2">
                    <span>• Kỳ này</span>
                    <span class="fw-bold">{{ $comparison['current'] }}%</span>
                </div>

                <div class="d-flex justify-content-between small mb-2">
                    <span>• Kỳ trước</span>
                    <span class="fw-bold">{{ $comparison['previous'] }}%</span>
                </div>

                <div class="d-flex justify-content-between small mb-3">
                    <span>• So sánh hiệu suất</span>
                    <span class="fw-bold 
                    {{ $comparison['trend'] === 'up' ? 'text-success' : '' }}
                    {{ $comparison['trend'] === 'down' ? 'text-danger' : '' }}">
                        {{ $comparison['delta'] > 0 ? '+' : '' }}{{ $comparison['delta'] }}%
                    </span>
                </div>

                <p class="small text-center mb-0 fw-semibold">
                    {{ $comparison['message'] }}
                </p>

            </div>
        </div>

        {{-- CHART --}}
        <div class="col-md-6">
            <div class="chart-card py-3">
                <h6 class="fw-bold mb-3 text-center">Tổng quan hiệu suất</h6>

                <div class="chart-wrapper">
                    @if($summary['total_events'] > 0)
                    <canvas id="reportPieChart"></canvas>
                    @else
                    <div class="text-center text-muted">
                        <i class="bi bi-bar-chart-steps fs-1"></i>
                        <p>Chưa có dữ liệu để hiển thị</p>
                    </div>
                    @endif
                </div>

            </div>
        </div>

        {{--LEGEND--}}
        <div class="col-md-3 side-card d-flex align-items-center">
            <ul class="chart-legend custom-legend" id="chartLegend"></ul>
        </div>

    </div>
</div>

</div>
@endsection


@push('script-log')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const chartData = @json($chart);
    const ctx = document.getElementById('reportPieChart');

    const doughnutLabel = {
        id: 'doughnutLabel',
        beforeDatasetsDraw(chart) {
            const {
                ctx,
                data
            } = chart;
            ctx.save();
            const x = chart.getDatasetMeta(0).data[0].x;
            const y = chart.getDatasetMeta(0).data[0].y;
            ctx.font = 'bold 30px sans-serif';
            ctx.fillStyle = '#033f33';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            // Hiển thị % tổng hoàn thành (lấy từ PHP summary)
            ctx.fillText('{{ $summary["completion_rate"] }}%', x, y);
        }
    };

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: chartData.map(i => i.label),
            datasets: [{
                data: chartData.map(i => i.value),
                backgroundColor: chartData.map(i => i.color),
                borderWidth: 0,
                cutout: '70%',
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: 30
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label(ctx) {
                            return ` ${ctx.label}: ${ctx.parsed}%`;
                        }
                    }
                }
            }
        },
        plugins: [doughnutLabel]
    });

    // Build Legend động từ màu trong Data
    const legendEl = document.getElementById('chartLegend');
    chartData.forEach((item) => {
        const li = document.createElement('li');
        li.className = "d-flex align-items-center justify-content-between mb-2 w-100";
        li.innerHTML = `
            <div class="d-flex align-items-center gap-2">
                <span style="width:12px; height:12px; border-radius:3px; background:${item.color}"></span>
                <span class="small">${item.label}</span>
            </div>
            <span class="fw-bold small">${item.value}%</span>
        `;
        legendEl.appendChild(li);
    });
</script>

@endpush


@push('style-log')
<style>
    /* CHUNG */
    .home-card {
        background: #edfefdff;
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 0rem 1rem rgba(0, 0, 0, .06);
        transition: .2s;
        border-bottom: 7px solid transparent;
    }

    .home-card:hover {
        background: #fff;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .06);
        border-bottom: 7px solid #c0e9deff;
        transform: translateY(-6px);
    }

    .btn-down {
        border: 2px dotted #18bfb0;
        color: #033f39;
        transition: .2s;
    }

    .btn-down:hover {
        background: #fff;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .06);
        border: 2px solid #18bfb0;
    }

    /* STAT */
    .stat-card {
        color: #033f33;
        transition: .2s;
        padding: 16px;
        border-radius: 16px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .06);
        text-align: center;
        font-weight: 700;
    }


    /* THANH TIẾN ĐỘ */
    .progress {
        background-color: #c0e9deff;
        border-radius: 999px;
        overflow: hidden;
    }

    .progress-bar {
        border-radius: 999px;
        background-color: #18bfb0;
        transition: width .4s ease;
    }

    /* BREAKDOWN */
    .break-card {
        padding: 2px 2px 15px 2px;
    }

    /* ACTIVITY + ACHIEVEMENT*/
    .ac-card {
        padding: 2px 2px 8px 2px;
    }

    /* CHART */
    .side-card {
        padding: 16px;
    }

    .chart-card {
        background: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 16px;
        border-radius: 16px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .06);
    }

    .chart-wrapper {
        position: relative;
        width: 100%;
        max-width: 300px;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .custom-legend {
        list-style: none;
        padding: 0;
        margin: 0;
        width: 100%;
    }

    .custom-legend li {
        display: grid;
        grid-template-columns: 14px 1fr auto;
        align-items: center;
        gap: 10px;
        padding: 6px 0;
        font-size: 13px;
        color: #4b5563;
    }

    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 3px;
    }

    .legend-label {
        white-space: nowrap;
    }

    .legend-value {
        font-weight: 600;
        color: #111827;
    }
</style>
@endpush