@extends('layouts.app')

@section('title', 'Weekly Reports')
@section('page_title', 'Project Weekly Attendance Reports')

@section('content')
<div class="rounded-3xl bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white p-6 shadow-xl mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 no-print">
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Weekly Attendance &amp; Payment Reports</h2>
        <p class="text-xs sm:text-sm text-blue-100/80 mt-1">Review weekly attendance, calculate wages, and export A4 Landscape PDF.</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm mb-6 no-print">
    <form method="GET" action="{{ route('project-reports.weekly') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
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
            <label class="block text-xs font-medium text-slate-500 mb-1">Select Week</label>
            <select name="week" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                @foreach($weeks as $w)
                    <option value="{{ $w['week_number'] }}" @selected($selectedWeek && $selectedWeek['week_number'] === $w['week_number'])>{{ $w['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-semibold">Generate</button>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('project-reports.export.pdf', array_merge(request()->query(), ['mode' => 'weekly'])) }}" class="flex-1 text-center rounded-xl border border-red-300 bg-red-50 text-red-700 px-3 py-2 text-xs font-semibold">PDF</a>
            <a href="{{ route('project-reports.export.excel', array_merge(request()->query(), ['mode' => 'weekly'])) }}" class="flex-1 text-center rounded-xl border border-emerald-300 bg-emerald-50 text-emerald-700 px-3 py-2 text-xs font-semibold">Excel</a>
            <button type="button" onclick="window.print()" class="flex-1 rounded-xl border border-slate-300 bg-white text-slate-700 px-3 py-2 text-xs font-semibold">Print</button>
        </div>
        @endif
    </form>
</div>

@if($project && $selectedWeek)
<!-- Header Banner -->
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm mb-5">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">Week {{ $selectedWeek['week_number'] }}</span>
                <h2 class="text-lg font-bold text-slate-900">{{ $project->project_name }}</h2>
            </div>
            <p class="text-xs text-slate-500 mt-1">{{ $project->project_location ?? 'Site' }} &bull; {{ \Carbon\Carbon::parse($selectedWeek['start_date'])->format('d M Y') }} – {{ \Carbon\Carbon::parse($selectedWeek['end_date'])->format('d M Y') }}</p>
        </div>
        <div class="flex gap-2 no-print">
            @if($selectedWeek['week_number'] > 1)
                <a href="{{ route('project-reports.weekly', array_merge(request()->query(), ['week' => $selectedWeek['week_number'] - 1])) }}" class="rounded-full border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">&larr; Previous Week</a>
            @endif
            @if($selectedWeek['week_number'] < count($weeks))
                <a href="{{ route('project-reports.weekly', array_merge(request()->query(), ['week' => $selectedWeek['week_number'] + 1])) }}" class="rounded-full border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">Next Week &rarr;</a>
            @endif
        </div>
    </div>
</div>

<!-- Top Summary Cards -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs font-semibold text-emerald-600">Total Present</div>
        <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $summary['P'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs font-semibold text-red-600">Total Absent</div>
        <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $summary['A'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs font-semibold text-orange-600">Total Half Day</div>
        <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $summary['H'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs font-semibold text-blue-600">Total Weekly Payment</div>
        <div class="text-2xl font-extrabold text-blue-700 mt-1">₹{{ number_format($totalWeeklyPayment, 0) }}</div>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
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
                @php
                    $badge = match($rec->status) {
                        'P' => 'bg-emerald-100 text-emerald-700',
                        'A' => 'bg-red-100 text-red-700',
                        'H' => 'bg-orange-100 text-orange-700',
                        'L' => 'bg-purple-100 text-purple-700',
                        default => 'bg-slate-100 text-slate-700',
                    };
                @endphp
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-2.5 text-slate-500">{{ $idx + 1 }}</td>
                    <td class="px-4 py-2.5 font-semibold text-slate-800">{{ $rec->labour?->name ?? 'N/A' }}</td>
                    <td class="px-4 py-2.5 text-slate-600">{{ $rec->attendance_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-2.5 text-slate-600">{{ $rec->day_name ?? $rec->attendance_date->format('l') }}</td>
                    <td class="px-4 py-2.5 text-center"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badge }}">{{ $rec->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No attendance recorded for this week.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Weekly Payment Calculation -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
    <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
        <h3 class="text-sm font-bold text-slate-800">Weekly Payment Calculation</h3>
        @if(auth()->user()->isAdmin())
        <form method="POST" action="{{ route('project-reports.save-payment') }}">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id }}">
            <input type="hidden" name="start_date" value="{{ $startDate }}">
            <input type="hidden" name="end_date" value="{{ $endDate }}">
            <input type="hidden" name="week" value="{{ $selectedWeek['week_number'] }}">
            <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 text-xs font-semibold">Save Weekly Payment</button>
        </form>
        @endif
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Employee Name</th>
                    <th class="px-4 py-3 text-center">Present</th>
                    <th class="px-4 py-3 text-center">Absent</th>
                    <th class="px-4 py-3 text-center">Half Day</th>
                    <th class="px-4 py-3 text-right">Daily Wage (₹)</th>
                    <th class="px-4 py-3 text-right">Total Payment (₹)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($paymentRows as $pr)
                <tr>
                    <td class="px-4 py-2.5 font-semibold text-slate-800">{{ $pr['name'] }}</td>
                    <td class="px-4 py-2.5 text-center text-emerald-700 font-semibold">{{ $pr['P'] }}</td>
                    <td class="px-4 py-2.5 text-center text-red-700 font-semibold">{{ $pr['A'] }}</td>
                    <td class="px-4 py-2.5 text-center text-orange-700 font-semibold">{{ $pr['H'] }}</td>
                    <td class="px-4 py-2.5 text-right">₹{{ number_format($pr['daily_wage'], 2) }}</td>
                    <td class="px-4 py-2.5 text-right font-bold text-slate-900">₹{{ number_format($pr['total_payment'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50 border-t border-slate-200 font-bold">
                <tr>
                    <td colspan="5" class="px-4 py-3 text-right text-slate-700">Total Weekly Payment:</td>
                    <td class="px-4 py-3 text-right text-blue-700 text-base">₹{{ number_format($totalWeeklyPayment, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Totals -->
<div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-emerald-600 font-medium">Total Present</div><div class="text-2xl font-bold text-emerald-600">{{ $summary['P'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-red-600 font-medium">Total Absent</div><div class="text-2xl font-bold text-red-600">{{ $summary['A'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-orange-600 font-medium">Total Half Day</div><div class="text-2xl font-bold text-orange-600">{{ $summary['H'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-slate-600 font-medium">Total Weekly Off</div><div class="text-2xl font-bold text-slate-700">{{ $summary['W'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-purple-600 font-medium">Total Leave</div><div class="text-2xl font-bold text-purple-600">{{ $summary['L'] }}</div></div>
</div>
@endif
@endsection
