@extends('layout.app')

@section('title', 'Kế hoạch cá nhân')

@section('content')

<h3 class="mb-1 fw-bold">Kế hoạch cá nhân</h3>
<p class="text-muted mb-4">Quản lý lịch trình và công việc hằng ngày</p>

<div class="row g-4">

    {{-- LỊCH --}}
    <div class="col-lg-9">
        <div class="bg-white p-3 rounded-4 shadow-sm">

            @php
            if ($viewMode === 'day') {
            $headerLabel = $baseDate->locale('vi')->isoFormat('dddd, DD/MM/YYYY');
            } elseif ($viewMode === 'month') {
            $headerLabel = 'Tháng ' . $baseDate->month . ', ' . $baseDate->year;
            } else {
            $headerLabel = 'Tuần ' . $baseDate->weekOfYear . ' · '
            . $start->format('d/m')
            . ' - '
            . $end->format('d/m');
            }
            @endphp

            {{-- HEADER --}}
            <div id="calendar-anchor"></div>
            <div class="d-flex justify-content-between align-items-center mb-3">

                <div class="d-flex align-items-center gap-2">

                    <a href="{{ route('calendar.index', [
                                'view' => $viewMode,
                                'date' => $prevDate->toDateString()
                            ]) }}" class="btn btn-sm btn-light">‹</a>

                    <strong>{{ $headerLabel }}</strong>

                    <a href="{{ route('calendar.index', [
                                'view' => $viewMode,
                                'date' => $nextDate->toDateString()
                            ]) }}" class="btn btn-sm btn-light">›</a>

                </div>

                <form
                    method="GET"
                    action="{{ route('calendar.index') }}"
                    class="me-2">
                    <input
                        type="date"
                        name="date"
                        class="form-control form-control-sm"
                        value="{{ $baseDate->toDateString() }}"
                        onchange="this.form.submit()">

                    <input type="hidden" name="view" value="{{ $viewMode }}">
                </form>

                <div class="btn-group btn-group-sm">
                    <a href="{{ route('calendar.index', ['view'=>'day','date'=>$baseDate->toDateString()]) }}"
                        class="btn btn-mode {{ $viewMode==='day'?'active':'' }}">
                        Ngày
                    </a>

                    <a href="{{ route('calendar.index', ['view'=>'week','date'=>$baseDate->toDateString()]) }}"
                        class="btn btn-mode {{ $viewMode==='week'?'active':'' }}">
                        Tuần
                    </a>

                    <a href="{{ route('calendar.index', ['view'=>'month','date'=>$baseDate->toDateString()]) }}"
                        class="btn btn-mode {{ $viewMode==='month'?'active':'' }}">
                        Tháng
                    </a>
                </div>

            </div>

            {{-- LỊCH --}}
            @php
            function eventIcon($event) {
            return match ($event->source_type) {
            'task' => 'bi-briefcase-fill',
            'todo' => 'bi-check-square-fill',
            'project' => 'bi-folder-fill',
            default => 'bi-calendar-event'
            };
            }
            @endphp

            {{-- LỊCH TUẦN --}}
            @if ($viewMode === 'week')
            @php
            $hours = range(0, 23);
            $nowHour = now()->hour;
            @endphp

            <div class="calendar-scroll">
                <table class="table table-bordered align-middle text-center mb-0 calendar-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width:70px"></th>
                            @foreach ($weekDays as $day)
                            <th>
                                {{ $day->locale('vi')->shortDayName }}<br>
                                <small>{{ $day->day }}</small>
                            </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($hours as $hour)
                        <tr class="{{ $hour === $nowHour ? 'current-hour' : '' }}">
                            <td class="text-muted small">
                                {{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00
                            </td>

                            @foreach ($weekDays as $day)
                            @php
                            $key = $day->toDateString() . ' ' . str_pad($hour,2,'0',STR_PAD_LEFT);
                            $cellEvents = $eventsByDateHour[$key] ?? [];
                            @endphp

                            <td class="calendar-cell week-cell {{ $day->isToday() ? 'today-cell' : '' }}">
                                @foreach ($cellEvents as $event)
                                <div class="event-item card-{{ $event->status }} small">
                                    <i class="bi {{ eventIcon($event) }} ecal-{{ $event->status }} small"></i>
                                    <span class="small">{{ $event->title }}</span>
                                </div>
                                @endforeach
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif


            {{-- LỊCH NGÀY --}}
            @if ($viewMode === 'day')
            @php
            $hours = range(0, 23);
            $nowHour = now()->hour;
            $dateKey = $baseDate->toDateString();
            @endphp

            <div class="calendar-scroll">
                <table class="table table-bordered align-middle mb-0 calendar-table">
                    <tbody>
                        @foreach ($hours as $hour)
                        @php
                        $key = $dateKey . ' ' . str_pad($hour,2,'0',STR_PAD_LEFT);
                        $cellEvents = $eventsByDateHour[$key] ?? [];
                        @endphp

                        <tr class="{{ $hour === $nowHour ? 'current-hour' : '' }}">
                            <td width="80" class="text-muted small">
                                {{ str_pad($hour,2,'0',STR_PAD_LEFT) }}:00
                            </td>

                            <td class="calendar-cell today-cell">
                                @foreach ($cellEvents as $event)
                                <div class="event-item card-{{ $event->status }} small">
                                    <i class="bi {{ eventIcon($event) }} ecal-{{ $event->status }} small"></i>
                                    <span class="small">{{ $event->title }}</span>
                                </div>
                                @endforeach
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif


            {{-- LỊCH THÁNG --}}
            @if ($viewMode === 'month')
            @php
            $monthStart = $baseDate->copy()->startOfMonth();
            $monthEnd = $baseDate->copy()->endOfMonth();

            $gridStart = $monthStart->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
            $gridEnd = $monthEnd->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);

            $cursor = $gridStart->copy();
            @endphp

            <table class="table table-bordered calendar-month">
                <thead class="table-light">
                    <tr>
                        @foreach (['T2','T3','T4','T5','T6','T7','CN'] as $d)
                        <th>{{ $d }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @while ($cursor <= $gridEnd)
                        <tr>
                        @for ($i = 0; $i < 7; $i++)
                            @php
                            $day=$cursor->copy();
                            $dayKey = $day->toDateString();
                            $dayEvents = $eventsByDate[$dayKey] ?? [];
                            @endphp

                            <td class="month-cell
                                {{ !$day->isSameMonth($baseDate) ? 'text-muted bg-light' : '' }}
                                {{ $day->isToday() ? 'today-cell' : '' }}">

                                <div class="fw-semibold small">{{ $day->day }}</div>

                                @foreach ($dayEvents as $event)
                                <div class="event-item card-{{ $event->status }} small">
                                    <i class="bi {{ eventIcon($event) }} ecal-{{ $event->status }} small"></i>
                                    <span class="small">{{ $event->title }}</span>
                                </div>
                                @endforeach
                            </td>

                            @php $cursor->addDay(); @endphp
                            @endfor
                            </tr>
                            @endwhile
                </tbody>
            </table>
            @endif

            {{--KẾT NỐI GG CALENDAR--}}
            <div class="d-flex justify-content-center gap-2 mt-3">

                @if(auth()->user()->googleAccount?->is_connected)

                <form action="{{ route('google.disconnect') }}" method="POST"
                    onsubmit="return confirm('Bạn chắc chắn muốn hủy kết nối Google Calendar?')">
                    @csrf
                    <button type="submit" class="btn btn-mode1 btn-sm">
                        Hủy kết nối Google Calendar
                    </button>
                </form>

                @else

                <a href="{{ route('google.connect') }}"
                    class="btn btn-mode btn-sm">
                    Kết nối Google Calendar
                </a>

                @endif

            </div>


        </div>
    </div>

    {{-- SỰ KIỆN SẮP TỚI --}}
    @php
    use Carbon\Carbon;

    $rangeStart = $baseDate->copy()->startOfDay();

    $rangeEnd = match ($viewMode) {
    'day' => $rangeStart->copy()->addDays(7),
    'week' => $rangeStart->copy()->addWeeks(2),
    'month' => $rangeStart->copy()->addMonths(2),
    default => $rangeStart->copy()->addDays(7),
    };

    $upcomingFiltered = [
    'project' => $upcomingEvents['project']->filter(
    fn ($e) => $e->start_at->between($rangeStart, $rangeEnd)
    ),
    'task' => $upcomingEvents['task']->filter(
    fn ($e) => $e->start_at->between($rangeStart, $rangeEnd)
    ),
    'todo' => $upcomingEvents['todo']->filter(
    fn ($e) => $e->start_at->between($rangeStart, $rangeEnd)
    ),
    ];
    @endphp

    <div class="col-lg-3">
        <div class="bg-white p-3 rounded-4 shadow-sm h-100">

            <h6 class="fw-bold mb-3">Sự kiện sắp tới</h6>

            {{-- ===== DỰ ÁN ===== --}}
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-folder"></i>
                    <strong class="small">Dự án</strong>
                </div>

                @forelse ($upcomingFiltered['project'] as $event)
                <div class="event-item card-{{ $event->status }}">
                    <div class="d-flex align-items-start gap-2">

                        <span class="status-dot status-{{ $event->status }}"></span>

                        <div class="flex-grow-1">
                            <div class="event-title small fw-semibold">
                                {{ $event->title }}
                            </div>

                            <small class="text-muted">
                                {{ $event->start_at->format('H:i d/m') }}
                            </small>
                        </div>

                        <span class="priority-pill">
                            <i class="bi bi-flag-fill
                                @if($event->priority=='high') text-danger
                                @elseif($event->priority=='medium') text-warning
                                @else text-success
                                @endif
                            "></i>
                        </span>
                    </div>
                </div>
                @empty
                <small class="text-muted fst-italic">Không có dự án sắp tới</small>
                @endforelse
            </div>

            {{-- ===== CÔNG VIỆC ===== --}}
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-briefcase"></i>
                    <strong class="small">Công việc</strong>
                </div>

                @forelse ($upcomingFiltered['task'] as $event)
                <div class="event-item card-{{ $event->status }}">
                    <div class="d-flex align-items-start gap-2">

                        <span class="status-dot status-{{ $event->status }}"></span>

                        <div class="flex-grow-1">
                            <div class="event-title small fw-semibold">
                                {{ $event->title }}
                            </div>

                            <small class="text-muted">
                                {{ $event->start_at->format('H:i d/m') }}
                            </small>
                        </div>

                        <span class="priority-pill">
                            <i class="bi bi-flag-fill
                                @if($event->priority=='high') text-danger
                                @elseif($event->priority=='medium') text-warning
                                @else text-success
                                @endif
                            "></i>
                        </span>
                    </div>
                </div>
                @empty
                <small class="text-muted fst-italic">Không có công việc sắp tới</small>
                @endforelse
            </div>

            {{-- ===== TO-DO ===== --}}
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-check2-square"></i>
                    <strong class="small">To-do</strong>
                </div>

                @forelse ($upcomingFiltered['todo'] as $event)
                <div class="event-item card-{{ $event->status }}">
                    <div class="d-flex align-items-start gap-2">

                        <span class="status-dot status-{{ $event->status }}"></span>

                        <div class="flex-grow-1">
                            <div class="event-title small fw-semibold">
                                {{ $event->title }}
                            </div>

                            <small class="text-muted">
                                {{ $event->start_at->format('H:i d/m') }}
                            </small>
                        </div>

                        <span class="priority-pill">
                            <i class="bi bi-flag-fill
                                @if($event->priority=='high') text-danger
                                @elseif($event->priority=='medium') text-warning
                                @else text-success
                                @endif
                            "></i>
                        </span>
                    </div>
                </div>
                @empty
                <small class="text-muted fst-italic">Không có to-do sắp tới</small>
                @endforelse
            </div>

        </div>
    </div>



</div>

@endsection

@push('style-calendar')
<style>
    /* NÚT NGÀY TUẦN THÁNG + GG CALENDAR */
    .btn-mode {
        border: none;
        background: #d5f2f2ff;
    }

    .btn-mode:hover,
    .btn-mode.active {
        border: none;
        background: #7fe5d8;
    }

    .btn-mode1 {
        border: none;
        background: #56d2c2ff;
    }

    .btn-mode1:hover {
        color: white;
        border: none;
        background: #ff6363ff;
    }

    /* THÀNH PHẦN BẢNG */
    .current-hour .calendar-cell {
        background: #FFF1CB;
    }

    .calendar-cell.today-cell {
        background: #d5f2f2ff
    }

    .current-hour .calendar-cell.today-cell {
        background: #789DBC;
        font-weight: 600;
    }

    /* BẢNG */
    .today-cell {
        height: 50px;
        vertical-align: top;
        padding: 2px;
    }

    .calendar-scroll {
        max-height: 480px;
        overflow-y: auto;
    }

    .calendar-table th,
    .calendar-month th {
        position: sticky;
        top: 0;
        background: #1bcfc0ff;
        z-index: 2;
    }

    .calendar-table td:first-child {
        position: sticky;
        left: 0;
        background: #7fe5d8;
        z-index: 1;
    }

    /* GIỚI HẠN HIỂN THỊ TUẦN */
    .week-cell {
        width: calc(100% / 8);
        word-wrap: break-word;
    }

    .week-cell .event-item span {
        display: -webkit-box;
        line-clamp: 2;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* GIỚI HẠN HIỂN THỊ THÁNG*/
    .calendar-month {
        table-layout: fixed;
        width: 100%;
    }

    .month-cell .event-item span {
        display: -webkit-box;
        line-clamp: 2;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }


    /* EVENT */
    .event {
        font-size: 12px;
        padding: 4px 6px;
        border-radius: 6px;
        margin-bottom: 4px;
        text-align: left;
        cursor: pointer;
    }

    .event-item {
        background: #fff;
        border-radius: 12px;
        padding: 8px 10px;
        margin-bottom: 6px;
        border: 2px solid transparent;
        transition: .2s;
        font-size: 0.8rem;
    }

    .event-item:hover {
        box-shadow: 0 6px 15px #31a1943a;
        transform: translateY(-2px);
    }

    /* EVENT VIỀN */
    .event-item.card-todo {
        border-color: #fce6aaff;
    }

    .taskCell-doing,
    .todoCell-doing,
    .event-item.card-doing {
        border-color: #9fd2f9ff;
    }

    .taskCell-pending,
    .todoCell-pending,
    .event-item.card-pending {
        border-color: #fe9292ff;
    }

    .taskCell-done,
    .todoCell-done,
    .event-item.card-done {
        border-color: #7fd8cfff;
    }

    /* EVENT CHẤM + ICON */
    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-top: 4px;
        flex-shrink: 0;
    }

    .status-todo {
        background: #f6c343;
    }

    .status-doing {
        background: #4aa3df;
    }

    .status-pending {
        background: #f95263;
    }

    .status-done {
        background: #39c181;
    }

    .ecal-todo {
        color: #f6c343;
    }

    .ecal-doing {
        color: #4aa3df;
    }

    .ecal-pending {
        color: #f95263;
    }

    .ecal-done {
        color: #39c181;
    }

    /* PRIORITY */
    .priority-pill {
        background: white;
        padding: 2px 4px;
        border-radius: 100px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }
</style>
@endpush

@push('script-calendar')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const calendarScroll = document.querySelector('.calendar-scroll');
        const currentRow = document.querySelector('tr.current-hour');

        if (!calendarScroll || !currentRow) return;

        // Vị trí của dòng giờ hiện tại
        const offsetTop = currentRow.offsetTop;

        // Scroll để giờ hiện tại nằm khoảng 1/3 từ trên xuống
        calendarScroll.scrollTo({
            top: offsetTop - calendarScroll.clientHeight / 3,
            behavior: 'smooth'
        });

        if (sessionStorage.getItem('calendarScrolled')) return;
        sessionStorage.setItem('calendarScrolled', '1');
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const el = document.getElementById('calendar-anchor');
        if (!el) return;

        el.scrollIntoView({
            behavior: 'instant'
        });
    });
</script>

@endpush