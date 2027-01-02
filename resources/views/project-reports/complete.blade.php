@extends('layouts.app')

@section('title', 'Project Reports')
@section('page_title', 'Complete Project Attendance Report')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm mb-6 no-print">
    <form method="GET" action="{{ route('project-reports.complete') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Project</label>
            <select name="project_id" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                @foreach($projects as $p)
                    <option value="{{ $p->id }}" @selected($project && $project->id === $p->id)>{{ $p->project_name }}</option>
                @endforeach
            </select>
        </div>
        @if($project)
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Start Date</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">End Date</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-semibold">Generate</button>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('project-reports.export.pdf', array_merge(request()->query(), ['mode' => 'complete'])) }}" class="flex-1 text-center rounded-xl border border-red-300 bg-red-50 text-red-700 px-3 py-2 text-xs font-semibold">PDF</a>
            <a href="{{ route('project-reports.export.excel', array_merge(request()->query(), ['mode' => 'complete'])) }}" class="flex-1 text-center rounded-xl border border-emerald-300 bg-emerald-50 text-emerald-700 px-3 py-2 text-xs font-semibold">Excel</a>
            <button type="button" onclick="window.print()" class="flex-1 rounded-xl border border-slate-300 bg-white text-slate-700 px-3 py-2 text-xs font-semibold">Print</button>
        </div>
        @endif
    </form>
</div>

@if($project)
<div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-slate-500">Total Employees</div><div class="text-2xl font-bold text-slate-900">{{ $totalLabour }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-blue-600">Working Days</div><div class="text-2xl font-bold text-blue-600">{{ $totalWorkingDays }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-emerald-600">Present</div><div class="text-2xl font-bold text-emerald-600">{{ $summary['P'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-red-600">Absent</div><div class="text-2xl font-bold text-red-600">{{ $summary['A'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-orange-600">Half Day</div><div class="text-2xl font-bold text-orange-600">{{ $summary['H'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-slate-600">Weekly Off</div><div class="text-2xl font-bold text-slate-700">{{ $summary['W'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-purple-600">Leave</div><div class="text-2xl font-bold text-purple-600">{{ $summary['L'] }}</div></div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-200 bg-slate-50 flex justify-between">
        <span class="text-sm font-bold text-slate-800">{{ $project->project_name }} &mdash; {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</span>
        <span class="text-xs text-slate-500">{{ $records->count() }} Entries</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Sl No</th>
                    <th class="px-4 py-3">Employee Name</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Day</th>
                    <th class="px-4 py-3 text-center">Attendance</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($records as $idx => $rec)
                <tr>
                    <td class="px-4 py-2.5 text-slate-500">{{ $idx + 1 }}</td>
                    <td class="px-4 py-2.5 font-semibold text-slate-800">{{ $rec->labour?->name ?? 'N/A' }}</td>
                    <td class="px-4 py-2.5 text-slate-600">{{ $rec->attendance_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-2.5 text-slate-600">{{ $rec->day_name ?? $rec->attendance_date->format('l') }}</td>
                    <td class="px-4 py-2.5 text-center font-bold">{{ $rec->status }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
