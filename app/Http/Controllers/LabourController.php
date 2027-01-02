<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Labour;
use App\Models\Setting;
use App\Models\WeeklyOff;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LabourController extends Controller
{
    public function index(Request $request): View
    {
        $query = Labour::with('projects');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('labour_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('work_type', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $labours = $query->orderBy('id')->paginate(15)->withQueryString();
        $nextCode = Labour::generateNextCode();
        $defaultWeeklyOff = Setting::getValue('default_weekly_off', 'Sunday');
        $defaultWage = Setting::getValue('default_daily_wage', '600');

        return view('labours.index', compact('labours', 'nextCode', 'defaultWeeklyOff', 'defaultWage'));
    }

    public function store(Request $request): RedirectResponse
    {
        $tenant = $request->user()?->tenant;
        if ($tenant) {
            $limit = match ($tenant->plan) {
                'free' => 5,
                'basic' => 20,
                default => null,
            };
            if ($limit !== null && Labour::where('tenant_id', $tenant->id)->count() >= $limit) {
                return back()->with('error', "Employee limit ({$limit}) reached for your {$tenant->plan} plan. Please upgrade to add more employees.");
            }
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'joining_date' => ['required', 'date'],
            'daily_wage' => ['required', 'numeric', 'min:0'],
            'weekly_off_day' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'work_type' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {
            $validated['labour_code'] = Labour::generateNextCode();
            $labour = Labour::create($validated);

            WeeklyOff::create([
                'labour_id' => $labour->id,
                'off_day' => $labour->weekly_off_day,
                'details' => 'Weekly Holiday',
            ]);
        });

        return redirect()->route('labours.index')->with('success', 'Labour added successfully.');
    }

    public function bulkStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.name' => ['required', 'string', 'max:255'],
            'rows.*.daily_wage' => ['required', 'numeric', 'min:0'],
            'rows.*.work_type' => ['nullable', 'string', 'max:100'],
        ]);

        $tenant = $request->user()?->tenant;
        if ($tenant) {
            $limit = match ($tenant->plan) {
                'free' => 5,
                'basic' => 20,
                default => null,
            };
            $currentCount = Labour::where('tenant_id', $tenant->id)->count();
            if ($limit !== null && ($currentCount + count($validated['rows'])) > $limit) {
                return back()->with('error', "Employee limit ({$limit}) reached for your {$tenant->plan} plan.");
            }
        }

        DB::transaction(function () use ($validated, $tenant) {
            foreach ($validated['rows'] as $row) {
                $labour = Labour::create([
                    'tenant_id' => $tenant?->id,
                    'labour_code' => Labour::generateNextCode(),
                    'name' => $row['name'],
                    'daily_wage' => $row['daily_wage'],
                    'work_type' => $row['work_type'] ?? null,
                    'joining_date' => now()->toDateString(),
                    'weekly_off_day' => 'Sunday',
                    'status' => 'active',
                ]);

                WeeklyOff::create([
                    'labour_id' => $labour->id,
                    'off_day' => 'Sunday',
                    'details' => 'Weekly Holiday',
                ]);
            }
        });

        return redirect()->route('labours.index')->with('success', count($validated['rows']) . ' employees added successfully.');
    }

    public function show(Labour $labour, Request $request): View
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $attendances = Attendance::where('labour_id', $labour->id)
            ->whereBetween('attendance_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderBy('attendance_date')
            ->get();

        $attendanceMap = $attendances->keyBy(fn ($a) => $a->attendance_date->format('Y-m-d'));

        $totals = [
            'P' => $attendances->where('status', 'P')->count(),
            'A' => $attendances->where('status', 'A')->count(),
            'W' => $attendances->where('status', 'W')->count(),
            'H' => $attendances->where('status', 'H')->count(),
            'L' => $attendances->where('status', 'L')->count(),
        ];

        $workingDays = max(1, $attendances->count() - $totals['W']);
        $effectivePresent = $totals['P'] + (0.5 * $totals['H']);
        $monthlyPercentage = $attendances->count() > 0 ? round(($effectivePresent / $workingDays) * 100, 1) : 0;

        $daysInMonth = $startDate->daysInMonth;
        $calendarDays = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateObj = Carbon::create($year, $month, $d);
            $dateStr = $dateObj->format('Y-m-d');
            $calendarDays[] = [
                'day' => $d,
                'date' => $dateStr,
                'day_name' => $dateObj->format('D'),
                'is_weekly_off' => $dateObj->format('l') === $labour->weekly_off_day,
                'status' => $attendanceMap->get($dateStr)?->status,
                'remarks' => $attendanceMap->get($dateStr)?->remarks,
            ];
        }

        return view('labours.show', compact(
            'labour',
            'month',
            'year',
            'attendances',
            'totals',
            'monthlyPercentage',
            'calendarDays'
        ));
    }

    public function update(Request $request, Labour $labour): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'joining_date' => ['required', 'date'],
            'daily_wage' => ['required', 'numeric', 'min:0'],
            'weekly_off_day' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'work_type' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($labour, $validated) {
            $labour->update($validated);
            WeeklyOff::updateOrCreate(
                ['labour_id' => $labour->id],
                ['off_day' => $validated['weekly_off_day']]
            );
        });

        return redirect()->route('labours.index')->with('success', 'Labour updated successfully.');
    }

    public function destroy(Labour $labour): RedirectResponse
    {
        $labour->delete();

        return redirect()->route('labours.index')->with('success', 'Labour deleted successfully.');
    }

    public function toggleStatus(Labour $labour): RedirectResponse
    {
        $labour->update([
            'status' => $labour->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('success', "Labour {$labour->name} is now {$labour->status}.");
    }
}
