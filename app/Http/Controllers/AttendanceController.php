<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Labour;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function register(Request $request): View
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);
        $search = $request->input('search');
        $weeklyOffFilter = $request->input('weekly_off');

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $dates = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateObj = Carbon::create($year, $month, $d);
            $dates[] = [
                'day' => $d,
                'date' => $dateObj->format('Y-m-d'),
                'label' => $dateObj->format('d/m'),
                'day_short' => $dateObj->format('D'),
                'day_full' => $dateObj->format('l'),
                'is_sunday' => $dateObj->isSunday(),
            ];
        }

        $labourQuery = Labour::where('status', 'active');
        if ($search) {
            $labourQuery->where('name', 'like', "%{$search}%");
        }
        if ($weeklyOffFilter) {
            $labourQuery->where('weekly_off_day', $weeklyOffFilter);
        }
        $labours = $labourQuery->orderBy('id')->get();

        $attendances = Attendance::whereBetween('attendance_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->whereIn('labour_id', $labours->pluck('id'))
            ->get();

        $attendanceMap = [];
        foreach ($attendances as $att) {
            $attendanceMap[$att->labour_id][$att->attendance_date->format('Y-m-d')] = $att->status;
        }

        $dailyTotals = [];
        foreach ($dates as $dt) {
            $dailyTotals[$dt['date']] = ['P' => 0, 'A' => 0, 'W' => 0, 'H' => 0, 'L' => 0];
        }

        $labourTotals = [];
        foreach ($labours as $labour) {
            $totals = ['P' => 0, 'A' => 0, 'W' => 0, 'H' => 0, 'L' => 0];
            foreach ($dates as $dt) {
                $status = $attendanceMap[$labour->id][$dt['date']] ?? null;
                if ($status && isset($totals[$status])) {
                    $totals[$status]++;
                    $dailyTotals[$dt['date']][$status]++;
                }
            }
            $labourTotals[$labour->id] = $totals;
        }

        return view('attendance.register', compact(
            'month',
            'year',
            'search',
            'weeklyOffFilter',
            'dates',
            'labours',
            'attendanceMap',
            'labourTotals',
            'dailyTotals'
        ));
    }

    public function markCell(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'labour_id' => ['required', 'exists:labours,id'],
            'attendance_date' => ['required', 'date'],
            'status' => ['nullable', 'in:P,A,W,H,L'],
        ]);

        if (empty($validated['status'])) {
            Attendance::where('labour_id', $validated['labour_id'])
                ->whereDate('attendance_date', $validated['attendance_date'])
                ->delete();
        } else {
            Attendance::updateOrCreate(
                [
                    'labour_id' => $validated['labour_id'],
                    'attendance_date' => $validated['attendance_date'],
                ],
                [
                    'status' => $validated['status'],
                    'marked_by' => auth()->id(),
                ]
            );
        }

        $dateObj = Carbon::parse($validated['attendance_date']);
        $monthStart = $dateObj->copy()->startOfMonth()->toDateString();
        $monthEnd = $dateObj->copy()->endOfMonth()->toDateString();

        $rowCounts = Attendance::where('labour_id', $validated['labour_id'])
            ->whereBetween('attendance_date', [$monthStart, $monthEnd])
            ->selectRaw("
                SUM(CASE WHEN status = 'P' THEN 1 ELSE 0 END) as P,
                SUM(CASE WHEN status = 'A' THEN 1 ELSE 0 END) as A,
                SUM(CASE WHEN status = 'W' THEN 1 ELSE 0 END) as W,
                SUM(CASE WHEN status = 'H' THEN 1 ELSE 0 END) as H,
                SUM(CASE WHEN status = 'L' THEN 1 ELSE 0 END) as L
            ")
            ->first();

        return response()->json([
            'success' => true,
            'status' => $validated['status'] ?? '',
            'row_totals' => [
                'P' => (int) ($rowCounts->P ?? 0),
                'A' => (int) ($rowCounts->A ?? 0),
                'W' => (int) ($rowCounts->W ?? 0),
                'H' => (int) ($rowCounts->H ?? 0),
                'L' => (int) ($rowCounts->L ?? 0),
            ],
        ]);
    }

    public function daily(Request $request): View
    {
        $date = $request->input('date', now()->toDateString());
        $dateObj = Carbon::parse($date);
        $dayName = $dateObj->format('l');

        $labours = Labour::where('status', 'active')->orderBy('name')->get();
        $existing = Attendance::whereDate('attendance_date', $date)
            ->pluck('status', 'labour_id')
            ->toArray();

        $summary = ['P' => 0, 'A' => 0, 'W' => 0, 'H' => 0, 'L' => 0];
        foreach ($existing as $st) {
            if (isset($summary[$st])) {
                $summary[$st]++;
            }
        }

        return view('attendance.daily', compact('date', 'dayName', 'labours', 'existing', 'summary'));
    }

    public function saveDaily(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'attendance_date' => ['required', 'date'],
            'attendance' => ['required', 'array'],
            'attendance.*' => ['required', 'in:P,A,W,H,L'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['attendance'] as $labourId => $status) {
                Attendance::updateOrCreate(
                    [
                        'labour_id' => (int) $labourId,
                        'attendance_date' => $validated['attendance_date'],
                    ],
                    [
                        'status' => $status,
                        'marked_by' => auth()->id(),
                    ]
                );
            }
        });

        return redirect()->route('attendance.daily', ['date' => $validated['attendance_date']])
            ->with('success', 'Daily attendance saved successfully.');
    }
}
