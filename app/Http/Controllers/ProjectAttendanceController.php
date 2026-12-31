<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Labour;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectAttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::orderByDesc('id')->get();
        $projectId = $request->input('project_id', $projects->first()?->id);
        $project = $projectId ? Project::find($projectId) : null;

        $dates = [];
        $labours = collect();
        $attendanceMap = [];
        $labourTotals = [];
        $availableLabours = collect();

        if ($project) {
            $cursor = $project->start_date->copy();
            $end = $project->end_date->copy();
            while ($cursor->lte($end)) {
                $dates[] = [
                    'date' => $cursor->toDateString(),
                    'day_num' => $cursor->format('d'),
                    'day_short' => $cursor->format('D'),
                ];
                $cursor->addDay();
            }

            $labours = $project->labours()->wherePivot('status', 'active')->orderBy('labours.name')->get();
            $assignedIds = $project->labours()->pluck('labours.id')->toArray();
            $availableLabours = Labour::where('status', 'active')->whereNotIn('id', $assignedIds)->orderBy('name')->get();

            $records = Attendance::where('project_id', $project->id)
                ->whereBetween('attendance_date', [$project->start_date->toDateString(), $project->end_date->toDateString()])
                ->get();

            foreach ($records as $rec) {
                $attendanceMap[$rec->labour_id][$rec->attendance_date->format('Y-m-d')] = $rec->status;
            }

            foreach ($labours as $labour) {
                $totals = ['P' => 0, 'A' => 0, 'H' => 0];
                foreach ($dates as $dt) {
                    $st = $attendanceMap[$labour->id][$dt['date']] ?? null;
                    if ($st && isset($totals[$st])) {
                        $totals[$st]++;
                    }
                }
                $labourTotals[$labour->id] = $totals;
            }
        }

        return view('project-attendance.index', compact(
            'projects',
            'project',
            'dates',
            'labours',
            'attendanceMap',
            'labourTotals',
            'availableLabours'
        ));
    }

    public function markCell(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'labour_id' => ['required', 'exists:labours,id'],
            'attendance_date' => ['required', 'date'],
            'status' => ['nullable', 'in:P,A,H'],
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $dayName = Carbon::parse($validated['attendance_date'])->format('l');

        if (empty($validated['status'])) {
            Attendance::where('project_id', $project->id)
                ->where('labour_id', $validated['labour_id'])
                ->whereDate('attendance_date', $validated['attendance_date'])
                ->delete();
        } else {
            Attendance::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'labour_id' => $validated['labour_id'],
                    'attendance_date' => $validated['attendance_date'],
                ],
                [
                    'day_name' => $dayName,
                    'status' => $validated['status'],
                    'marked_by' => auth()->id(),
                ]
            );
        }

        $counts = Attendance::where('project_id', $project->id)
            ->where('labour_id', $validated['labour_id'])
            ->whereBetween('attendance_date', [$project->start_date->toDateString(), $project->end_date->toDateString()])
            ->selectRaw("
                SUM(CASE WHEN status = 'P' THEN 1 ELSE 0 END) as P,
                SUM(CASE WHEN status = 'A' THEN 1 ELSE 0 END) as A,
                SUM(CASE WHEN status = 'H' THEN 1 ELSE 0 END) as H
            ")
            ->first();

        return response()->json([
            'success' => true,
            'totals' => [
                'P' => (int) ($counts->P ?? 0),
                'A' => (int) ($counts->A ?? 0),
                'H' => (int) ($counts->H ?? 0),
            ],
        ]);
    }
}
