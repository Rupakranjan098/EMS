<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Project;
use App\Models\Setting;
use App\Models\WeeklyPayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProjectReportController extends Controller
{
    private function getWeeklyData(Request $request): array
    {
        $projects = Project::orderByDesc('id')->get();
        $projectId = $request->input('project_id', $projects->first()?->id);
        $project = $projectId ? Project::find($projectId) : null;

        $weeks = [];
        $selectedWeek = null;
        $records = collect();
        $summary = ['P' => 0, 'A' => 0, 'H' => 0, 'W' => 0, 'L' => 0];
        $paymentRows = collect();
        $totalWeeklyPayment = 0;
        $startDate = null;
        $endDate = null;

        if ($project) {
            $startDate = $request->input('start_date', $project->start_date->toDateString());
            $endDate = $request->input('end_date', $project->end_date->toDateString());
            $weeks = $project->getWeeks($startDate, $endDate);

            $weekNum = (int) $request->input('week', 1);
            $selectedWeek = collect($weeks)->firstWhere('week_number', $weekNum) ?? ($weeks[0] ?? null);

            if ($selectedWeek) {
                $records = Attendance::with('labour')
                    ->where('project_id', $project->id)
                    ->whereBetween('attendance_date', [$selectedWeek['start_date'], $selectedWeek['end_date']])
                    ->orderBy('attendance_date')
                    ->orderBy('labour_id')
                    ->get();

                $summary = [
                    'P' => $records->where('status', 'P')->count(),
                    'A' => $records->where('status', 'A')->count(),
                    'H' => $records->where('status', 'H')->count(),
                    'W' => $records->where('status', 'W')->count(),
                    'L' => $records->where('status', 'L')->count(),
                ];

                $labours = $project->labours()->orderBy('labours.name')->get();
                $grouped = $records->groupBy('labour_id');

                $paymentRows = $labours->map(function ($labour) use ($grouped, &$totalWeeklyPayment) {
                    $recs = $grouped->get($labour->id, collect());
                    $p = $recs->where('status', 'P')->count();
                    $a = $recs->where('status', 'A')->count();
                    $h = $recs->where('status', 'H')->count();
                    $wage = (float) $labour->daily_wage;
                    $payment = ($p * $wage) + ($h * ($wage / 2));
                    $totalWeeklyPayment += $payment;

                    return [
                        'labour_id' => $labour->id,
                        'name' => $labour->name,
                        'P' => $p,
                        'A' => $a,
                        'H' => $h,
                        'daily_wage' => $wage,
                        'total_payment' => $payment,
                    ];
                });
            }
        }

        return compact('projects', 'project', 'weeks', 'selectedWeek', 'records', 'summary', 'paymentRows', 'totalWeeklyPayment', 'startDate', 'endDate');
    }

    public function weekly(Request $request): View
    {
        return view('project-reports.weekly', $this->getWeeklyData($request));
    }

    public function complete(Request $request): View
    {
        $projects = Project::orderByDesc('id')->get();
        $projectId = $request->input('project_id', $projects->first()?->id);
        $project = $projectId ? Project::find($projectId) : null;

        $startDate = $project ? $request->input('start_date', $project->start_date->toDateString()) : null;
        $endDate = $project ? $request->input('end_date', $project->end_date->toDateString()) : null;

        $records = collect();
        $summary = ['P' => 0, 'A' => 0, 'H' => 0, 'W' => 0, 'L' => 0];
        $totalLabour = 0;
        $totalWorkingDays = 0;

        if ($project && $startDate && $endDate) {
            $records = Attendance::with('labour')
                ->where('project_id', $project->id)
                ->whereBetween('attendance_date', [$startDate, $endDate])
                ->orderBy('attendance_date')
                ->orderBy('labour_id')
                ->get();

            $summary = [
                'P' => $records->where('status', 'P')->count(),
                'A' => $records->where('status', 'A')->count(),
                'H' => $records->where('status', 'H')->count(),
                'W' => $records->where('status', 'W')->count(),
                'L' => $records->where('status', 'L')->count(),
            ];

            $totalLabour = $project->labours()->count();
            $totalWorkingDays = $records->pluck('attendance_date')->unique()->count();
        }

        return view('project-reports.complete', compact(
            'projects',
            'project',
            'startDate',
            'endDate',
            'records',
            'summary',
            'totalLabour',
            'totalWorkingDays'
        ));
    }

    public function exportPdf(Request $request)
    {
        $mode = $request->input('mode', 'weekly');
        $companyName = Setting::getValue('company_name', 'Employee Management System');

        if ($mode === 'complete') {
            $project = Project::findOrFail($request->input('project_id'));
            $startDate = $request->input('start_date', $project->start_date->toDateString());
            $endDate = $request->input('end_date', $project->end_date->toDateString());
            $records = Attendance::with('labour')
                ->where('project_id', $project->id)
                ->whereBetween('attendance_date', [$startDate, $endDate])
                ->orderBy('attendance_date')
                ->orderBy('labour_id')
                ->get();

            $summary = [
                'P' => $records->where('status', 'P')->count(),
                'A' => $records->where('status', 'A')->count(),
                'H' => $records->where('status', 'H')->count(),
                'W' => $records->where('status', 'W')->count(),
                'L' => $records->where('status', 'L')->count(),
            ];

            $pdf = Pdf::loadView('project-reports.pdf', compact('mode', 'companyName', 'project', 'startDate', 'endDate', 'records', 'summary'))
                ->setPaper('a4', 'portrait');

            return $pdf->download("project-complete-report-{$project->project_code}.pdf");
        }

        $data = $this->getWeeklyData($request);
        $data['mode'] = 'weekly';
        $data['companyName'] = $companyName;

        $pdf = Pdf::loadView('project-reports.pdf', $data)->setPaper('a4', 'landscape');
        $weekNum = $data['selectedWeek']['week_number'] ?? 1;

        return $pdf->download("project-week-{$weekNum}-report.pdf");
    }

    public function savePayment(Request $request): RedirectResponse
    {
        $data = $this->getWeeklyData($request);
        if (! $data['project'] || ! $data['selectedWeek']) {
            return back()->with('error', 'Please select a valid project and week.');
        }

        DB::transaction(function () use ($data) {
            foreach ($data['paymentRows'] as $row) {
                WeeklyPayment::updateOrCreate(
                    [
                        'project_id' => $data['project']->id,
                        'labour_id' => $row['labour_id'],
                        'week_start_date' => $data['selectedWeek']['start_date'],
                        'week_end_date' => $data['selectedWeek']['end_date'],
                    ],
                    [
                        'week_number' => $data['selectedWeek']['week_number'],
                        'present_days' => $row['P'],
                        'absent_days' => $row['A'],
                        'half_days' => $row['H'],
                        'daily_wage' => $row['daily_wage'],
                        'total_payment' => $row['total_payment'],
                    ]
                );
            }
        });

        return back()->with('success', "Weekly payment saved for Week {$data['selectedWeek']['week_number']}.");
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $mode = $request->input('mode', 'weekly');
        if ($mode === 'complete') {
            $project = Project::findOrFail($request->input('project_id'));
            $startDate = $request->input('start_date', $project->start_date->toDateString());
            $endDate = $request->input('end_date', $project->end_date->toDateString());
            $records = Attendance::with('labour')
                ->where('project_id', $project->id)
                ->whereBetween('attendance_date', [$startDate, $endDate])
                ->orderBy('attendance_date')
                ->orderBy('labour_id')
                ->get();
            $filename = "project-complete-report-{$project->project_code}.xlsx";
        } else {
            $data = $this->getWeeklyData($request);
            $records = $data['records'];
            $weekNum = $data['selectedWeek']['week_number'] ?? 1;
            $filename = "project-week-{$weekNum}-report.xlsx";
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(['Sl No', 'Employee Name', 'Date', 'Day', 'Attendance'], null, 'A1');

        $row = 2;
        foreach ($records as $idx => $rec) {
            $sheet->fromArray([
                $idx + 1,
                $rec->labour?->name ?? 'N/A',
                $rec->attendance_date->format('d/m/Y'),
                $rec->day_name ?? $rec->attendance_date->format('l'),
                $rec->status,
            ], null, "A{$row}");
            $row++;
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
