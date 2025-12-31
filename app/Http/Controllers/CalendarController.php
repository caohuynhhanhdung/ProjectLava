<?php

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use App\Services\CalendarEventService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request, CalendarEventService $calendar)
    {
        $userId   = Auth::id();
        $viewMode = $request->get('view', 'week');
        $dateParam = $request->get('date');

        /*
        |--------------------------------------------------------------------------
        | 1. Ngày gốc
        |--------------------------------------------------------------------------
        */
        $baseDate = $dateParam
            ? Carbon::parse($dateParam)
            : Carbon::now();

        /*
        |--------------------------------------------------------------------------
        | 2. Xác định khoảng thời gian
        |--------------------------------------------------------------------------
        */
        switch ($viewMode) {
            case 'day':
                $start = $baseDate->copy()->startOfDay();
                $end   = $baseDate->copy()->endOfDay();
                break;

            case 'month':
                $start = $baseDate->copy()->startOfMonth()->startOfWeek();
                $end   = $baseDate->copy()->endOfMonth()->endOfWeek();
                break;

            default: // week
                $start = $baseDate->copy()->startOfWeek();
                $end   = $baseDate->copy()->endOfWeek();
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Prev / Next
        |--------------------------------------------------------------------------
        */
        switch ($viewMode) {
            case 'day':
                $prevDate = $baseDate->copy()->subDay();
                $nextDate = $baseDate->copy()->addDay();
                break;

            case 'month':
                $prevDate = $baseDate->copy()->subMonthNoOverflow();
                $nextDate = $baseDate->copy()->addMonthNoOverflow();
                break;

            default:
                $prevDate = $baseDate->copy()->subWeek();
                $nextDate = $baseDate->copy()->addWeek();
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Lấy CALENDAR EVENTS
        |--------------------------------------------------------------------------
        */
        $events = CalendarEvent::where('user_id', $userId)
            ->whereBetween('start_at', [$start, $end])
            ->orderBy('start_at')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 5. Chuẩn hóa dữ liệu cho VIEW
        |--------------------------------------------------------------------------
        */

        $eventsByDate = $calendar->groupByDate($events);
        $eventsByDateHour = $calendar->groupByDateHour($events);

        /*
        |--------------------------------------------------------------------------
        | 6. Sidebar: sự kiện sắp tới
        |--------------------------------------------------------------------------
        */
        $upcomingBase = CalendarEvent::where('user_id', $userId)
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->get();

        $upcomingEvents = [
            'project' => $upcomingBase->where('source_type', 'project')->take(3),
            'task'    => $upcomingBase->where('source_type', 'task')->take(3),
            'todo'    => $upcomingBase->where('source_type', 'todo')->take(3),
        ];

        /*
        |--------------------------------------------------------------------------
        | 7. Danh sách ngày (week / day)
        |--------------------------------------------------------------------------
        */
        $weekDays = [];

        if ($viewMode === 'week') {
            for ($i = 0; $i < 7; $i++) {
                $weekDays[] = $start->copy()->addDays($i);
            }
        }

        if ($viewMode === 'day') {
            $weekDays[] = $baseDate->copy();
        }

        /*
        |--------------------------------------------------------------------------
        | 8. Return view
        |--------------------------------------------------------------------------
        */
        return view('main.calendar', compact(
            'viewMode',
            'baseDate',
            'start',
            'end',
            'prevDate',
            'nextDate',
            'weekDays',
            'events',
            'eventsByDate',
            'eventsByDateHour',
            'upcomingEvents'
        ));
    }
}
