<?php

namespace App\Http\Controllers;

use App\Models\Labour;
use App\Models\Project;
use App\Models\WeeklyOff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::withCount('labours');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('project_name', 'like', "%{$search}%")
                  ->orWhere('project_code', 'like', "%{$search}%")
                  ->orWhere('project_location', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $projects = $query->orderByDesc('id')->paginate(12)->withQueryString();
        $nextCode = Project::generateNextCode();

        return view('projects.index', compact('projects', 'nextCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_name' => ['required', 'string', 'max:255'],
            'project_location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,completed'],
        ]);

        $validated['project_code'] = Project::generateNextCode();
        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project): View
    {
        $project->load(['labours' => fn ($q) => $q->orderBy('name')]);
        $weeks = $project->getWeeks();
        $assignedIds = $project->labours->pluck('id')->toArray();
        $availableLabours = Labour::where('status', 'active')
            ->whereNotIn('id', $assignedIds)
            ->orderBy('name')
            ->get();

        return view('projects.show', compact('project', 'weeks', 'availableLabours'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'project_name' => ['required', 'string', 'max:255'],
            'project_location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,completed'],
        ]);

        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }

    public function toggleStatus(Project $project): RedirectResponse
    {
        $project->update([
            'status' => $project->status === 'active' ? 'completed' : 'active',
        ]);

        return back()->with('success', "Project {$project->project_name} marked as {$project->status}.");
    }

    public function assignLabour(Request $request, Project $project): RedirectResponse
    {
        $mode = $request->input('mode', 'existing');

        if ($mode === 'new') {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['nullable', 'string', 'max:20'],
                'daily_wage' => ['nullable', 'numeric', 'min:0'],
                'joining_date' => ['required', 'date'],
                'assignment_date' => ['required', 'date'],
                'labour_status' => ['required', 'in:active,inactive'],
            ]);

            DB::transaction(function () use ($validated, $project) {
                $labour = Labour::create([
                    'labour_code' => Labour::generateNextCode(),
                    'name' => $validated['name'],
                    'phone' => $validated['phone'] ?? null,
                    'daily_wage' => $validated['daily_wage'] ?? 0,
                    'joining_date' => $validated['joining_date'],
                    'weekly_off_day' => 'Sunday',
                    'status' => 'active',
                ]);

                WeeklyOff::create([
                    'labour_id' => $labour->id,
                    'off_day' => 'Sunday',
                    'details' => 'Weekly Holiday',
                ]);

                $project->labours()->attach($labour->id, [
                    'assignment_date' => $validated['assignment_date'],
                    'status' => $validated['labour_status'],
                ]);
            });

            return back()->with('success', 'New labour created and assigned to project.');
        }

        $validated = $request->validate([
            'labour_ids' => ['required_without:labour_id', 'array'],
            'labour_ids.*' => ['exists:labours,id'],
            'labour_id' => ['nullable', 'exists:labours,id'],
            'assignment_date' => ['required', 'date'],
            'labour_status' => ['required', 'in:active,inactive'],
        ]);

        $ids = $validated['labour_ids'] ?? ($validated['labour_id'] ? [$validated['labour_id']] : []);
        $syncData = [];
        foreach ($ids as $id) {
            $syncData[$id] = [
                'assignment_date' => $validated['assignment_date'],
                'status' => $validated['labour_status'],
            ];
        }

        $project->labours()->syncWithoutDetaching($syncData);

        return back()->with('success', count($ids) . ' employee(s) assigned to project.');
    }

    public function removeLabour(Project $project, Labour $labour): RedirectResponse
    {
        $project->labours()->detach($labour->id);

        return back()->with('success', "{$labour->name} removed from project.");
    }
}
