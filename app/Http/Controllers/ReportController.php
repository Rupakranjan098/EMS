<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Labour;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function buildReportData(Request $request): array
    {
        $type = $request->input('type', 'monthly');
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);
        $labourId = $request->input('labour_id');

        if ($type === 'daily') {
            $from = $request->input('from_date', now()->toDateString());
            $to = $from;
        } elseif ($type === 'weekly') {
            $from = $request->input('from_date', now()->startOfWeek()->toDateString());
            $to = $request->input('to_date', now()->endOfWeek()->toDateString());
        } elseif ($request->filled('from_date') && $request->filled('to_date')) {
            $from = $request->input('from_date');
            $to = $request->input('to_date');
        } else {
            $start = Carbon::create($year, $month, 1)->startOfMonth();
            $from = $start->toDateString();
            $to = $start->copy()->endOfMonth()->toDateString();
        }

        $query = Attendance::with('labour')
            ->whereBetween('attendance_date', [$from, $to]);

        if ($labourId) {
            $query->where('labour_id', $labourId);
        }

        if ($type === 'absence') {
            $query->where('status', 'A');
        } elseif ($type === 'weekly_off') {
            $query->where('status', 'W');
        }

        $records = $query->orderBy('attendance_date')->orderBy('labour_id')->get();

        $summary = [
            'P' => $records->where('status', 'P')->count(),
            'A' => $records->where('status', 'A')->count(),
            'W' => $records->where('status', 'W')->count(),
            'H' => $records->where('status', 'H')->count(),
            'L' => $records->where('status', 'L')->count(),
        ];

        return compact('type', 'month', 'year', 'labourId', 'from', 'to', 'records', 'summary');
    }

    public function index(Request $request): View
    {
        $data = $this->buildReportData($request);
        $data['labours'] = Labour::orderBy('name')->get();

        return view('reports.index', $data);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->buildReportData($request);
        $data['companyName'] = Setting::getValue('company_name', 'Employee Management System');

        $start = Carbon::parse($data['from']);
        $end = Carbon::parse($data['to']);
        $dates = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $dates[] = [
                'date' => $cursor->toDateString(),
                'label' => $cursor->format('d/m'),
                'day' => $cursor->format('D'),
            ];
            $cursor->addDay();
        }

        $laboursQuery = Labour::where('status', 'active')->orderBy('id');
        if ($data['labourId']) {
            $laboursQuery->where('id', (int) $data['labourId']);
        }
        $labours = $laboursQuery->get();

        $attendanceMap = [];
        foreach ($data['records'] as $rec) {
            $attendanceMap[$rec->labour_id][$rec->attendance_date->format('Y-m-d')] = $rec->status;
        }

        $data['dates'] = $dates;
        $data['labours'] = $labours;
        $data['attendanceMap'] = $attendanceMap;

        $pdf = Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->download("attendance-register-{$data['from']}-to-{$data['to']}.pdf");
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Attendance Report');

        $sheet->fromArray(['Sl No.', 'Employee Code', 'Employee Name', 'Date', 'Day', 'Status'], null, 'A1');

        $rowNum = 2;
        foreach ($data['records'] as $idx => $rec) {
            $sheet->fromArray([
                $idx + 1,
                $rec->labour?->labour_code ?? '-',
                $rec->labour?->name ?? 'N/A',
                $rec->attendance_date->format('Y-m-d'),
                $rec->attendance_date->format('l'),
                $rec->status,
            ], null, "A{$rowNum}");
            $rowNum++;
        }

        $filename = "attendance-report-{$data['from']}-to-{$data['to']}.xlsx";

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
