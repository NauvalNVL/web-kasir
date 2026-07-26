<?php

namespace App\Http\Controllers\Admin;

use App\Features\Admin\Services\ReportService;
use App\Exports\ReportExport;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function index(Request $request)
    {
        $data = $this->reportService->getReportData($request);
        return view('admin.reports.index', $data);
    }

    public function exportExcel(Request $request)
    {
        $data = $this->reportService->getReportData($request);
        return Excel::download(new ReportExport($data), 'laporan-penjualan.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $data = $this->reportService->getReportData($request);
        $pdf = Pdf::loadView('admin.reports.pdf', $data);
        return $pdf->download('laporan-penjualan.pdf');
    }
}
