<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Labour;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();

        $totalLabour = Labour::count();
        $activeLabour = Labour::where('status', 'active')->count();
        $activeProjectsCount = Project::where('status', 'active')->count();
        $projectsList = Project::withCount('labours')->orderByDesc('id')->limit(5)->get();

        $todayStats = Attendance::whereDate('attendance_date', $today->toDateString())
            ->selectRaw("
                SUM(CASE WHEN status = 'P' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN status = 'A' THEN 1 ELSE 0 END) as absent_count,
                SUM(CASE WHEN status = 'W' THEN 1 ELSE 0 END) as weekly_off_count,
                SUM(CASE WHEN status = 'H' THEN 1 ELSE 0 END) as half_day_count,
                SUM(CASE WHEN status = 'L' THEN 1 ELSE 0 END) as leave_count
            ")
            ->first();

        $presentToday = (int) ($todayStats->present_count ?? 0);
        $absentToday = (int) ($todayStats->absent_count ?? 0);
        $weeklyOffToday = (int) ($todayStats->weekly_off_count ?? 0);
        $halfDayToday = (int) ($todayStats->half_day_count ?? 0);
        $leaveToday = (int) ($todayStats->leave_count ?? 0);

        $totalWorkingDays = Attendance::whereBetween('attendance_date', [$monthStart->toDateString(), $today->toDateString()])
            ->distinct('attendance_date')
            ->count('attendance_date');

        $monthTotals = Attendance::whereBetween('attendance_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->selectRaw("
                COUNT(*) as total_records,
                SUM(CASE WHEN status = 'P' THEN 1 ELSE 0 END) as p_count,
                SUM(CASE WHEN status = 'H' THEN 1 ELSE 0 END) as h_count,
                SUM(CASE WHEN status = 'W' THEN 1 ELSE 0 END) as w_count
            ")
            ->first();

        $effectiveDenominator = max(1, (int) ($monthTotals->total_records ?? 0) - (int) ($monthTotals->w_count ?? 0));
        $effectivePresent = (float) ($monthTotals->p_count ?? 0) + (0.5 * (float) ($monthTotals->h_count ?? 0));
        $monthlyAttendancePercentage = $monthTotals->total_records > 0
            ? round(($effectivePresent / $effectiveDenominator) * 100, 1)
            : 0;

        $recentActivity = Attendance::with(['labour:id,name,labour_code', 'marker:id,name'])
            ->orderByDesc('updated_at')
            ->limit(10)
            ->get();

        $labourOverview = Labour::where('status', 'active')
            ->withCount([
                'attendances as present_count' => fn ($q) => $q->whereBetween('attendance_date', [$monthStart->toDateString(), $monthEnd->toDateString()])->where('status', 'P'),
                'attendances as absent_count' => fn ($q) => $q->whereBetween('attendance_date', [$monthStart->toDateString(), $monthEnd->toDateString()])->where('status', 'A'),
                'attendances as half_day_count' => fn ($q) => $q->whereBetween('attendance_date', [$monthStart->toDateString(), $monthEnd->toDateString()])->where('status', 'H'),
            ])
            ->orderBy('name')
            ->limit(10)
            ->get();

        // Weekly chart (last 7 days)
        $weeklyLabels = [];
        $weeklyPresent = [];
        $weeklyAbsent = [];
        $weeklyOther = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = $today->copy()->subDays($i);
            $weeklyLabels[] = $d->format('D d/m');
            $dayRow = Attendance::whereDate('attendance_date', $d->toDateString())
                ->selectRaw("
                    SUM(CASE WHEN status = 'P' THEN 1 ELSE 0 END) as p,
                    SUM(CASE WHEN status = 'A' THEN 1 ELSE 0 END) as a,
                    SUM(CASE WHEN status IN ('H','L','W') THEN 1 ELSE 0 END) as o
                ")->first();
            $weeklyPresent[] = (int) ($dayRow->p ?? 0);
            $weeklyAbsent[] = (int) ($dayRow->a ?? 0);
            $weeklyOther[] = (int) ($dayRow->o ?? 0);
        }

        // Monthly chart (days of current month up to today)
        $monthlyLabels = [];
        $monthlyPresent = [];
        $monthlyAbsent = [];
        $cursor = $monthStart->copy();
        while ($cursor->lte($today)) {
            $monthlyLabels[] = $cursor->format('d');
            $row = Attendance::whereDate('attendance_date', $cursor->toDateString())
                ->selectRaw("
                    SUM(CASE WHEN status = 'P' THEN 1 ELSE 0 END) as p,
                    SUM(CASE WHEN status = 'A' THEN 1 ELSE 0 END) as a
                ")->first();
            $monthlyPresent[] = (int) ($row->p ?? 0);
            $monthlyAbsent[] = (int) ($row->a ?? 0);
            $cursor->addDay();
        }

        return view('dashboard', compact(
            'totalLabour',
            'activeLabour',
            'activeProjectsCount',
            'projectsList',
            'presentToday',
            'absentToday',
            'weeklyOffToday',
            'halfDayToday',
            'leaveToday',
            'totalWorkingDays',
            'monthlyAttendancePercentage',
            'recentActivity',
            'labourOverview',
            'weeklyLabels',
            'weeklyPresent',
            'weeklyAbsent',
            'weeklyOther',
            'monthlyLabels',
            'monthlyPresent',
            'monthlyAbsent'
        ));
    }
}
