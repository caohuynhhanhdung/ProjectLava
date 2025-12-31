<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Report\ReportService;
use App\Services\Report\ReportPresenter;
use App\Exports\ReportExport;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class UserReportController extends Controller
{
    public function index(Request $request, ReportService $reportService)
    {
        $range = $request->get('range', 'month');

        $report = $reportService->build([
            'user_id' => Auth::id(),
            'range'   => $range,
        ]);

        $presenter = new ReportPresenter($report, $range);

        return view('main.reports', array_merge(
            ['range' => $range],
            $presenter->forView()
        ));
    }

    public function export(Request $request, ReportService $reportService)
    {
        $range = $request->get('range', 'month');

        // 1. Build data 
        $report = $reportService->build([
            'user_id' => Auth::id(),
            'range'   => $range,
        ]);

        // 2. Presenter
        $presenter = new ReportPresenter($report, $range);

        // 3. File name
        $fileName = 'BaoCao_TienDo_' . now()->format('d-m-Y') . '.xlsx';

        // 4. Export
        return Excel::download(
            new ReportExport($presenter, $range),
            $fileName
        );
    }
}
