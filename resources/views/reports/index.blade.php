@extends('layouts.app')

@section('title', 'Reports')
@section('page_title', 'Attendance Reports & Exports')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm mb-6 no-print">
    <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Report Type</label>
            <select name="type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="daily" @selected($type === 'daily')>Daily Attendance</option>
                <option value="weekly" @selected($type === 'weekly')>Weekly Attendance</option>
                <option value="monthly" @selected($type === 'monthly')>Monthly Attendance</option>
                <option value="individual" @selected($type === 'individual')>Individual Labour</option>
                <option value="absence" @selected($type === 'absence')>Absence Report</option>
                <option value="weekly_off" @selected($type === 'weekly_off')>Weekly Off Report</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">From Date</label>
            <input type="date" name="from_date" value="{{ $from }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">To Date</label>
            <input type="date" name="to_date" value="{{ $to }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Labour</label>
            <select name="labour_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Labours</option>
                @foreach($labours as $l)
                    <option value="{{ $l->id }}" @selected($labourId == $l->id)>{{ $l->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-semibold">Generate</button>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('reports.export.pdf', request()->query()) }}" class="flex-1 text-center rounded-xl border border-red-300 bg-red-50 hover:bg-red-100 text-red-700 px-3 py-2 text-xs font-semibold">PDF</a>
            <a href="{{ route('reports.export.excel', request()->query()) }}" class="flex-1 text-center rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-3 py-2 text-xs font-semibold">Excel</a>
            <button type="button" onclick="window.print()" class="flex-1 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 px-3 py-2 text-xs font-semibold">Print</button>
        </div>
    </form>
</div>

<!-- Summary -->
<div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-emerald-600 font-medium">Present</div><div class="text-2xl font-bold text-emerald-600">{{ $summary['P'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-red-600 font-medium">Absent</div><div class="text-2xl font-bold text-red-600">{{ $summary['A'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-slate-600 font-medium">Weekly Off</div><div class="text-2xl font-bold text-slate-700">{{ $summary['W'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-orange-600 font-medium">Half Day</div><div class="text-2xl font-bold text-orange-600">{{ $summary['H'] }}</div></div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center"><div class="text-xs text-purple-600 font-medium">Leave</div><div class="text-2xl font-bold text-purple-600">{{ $summary['L'] }}</div></div>
</div>

<!-- Report Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-200 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-slate-800">{{ ucfirst(str_replace('_', ' ', $type)) }} Report ({{ $from }} to {{ $to }})</h3>
        <span class="text-xs text-slate-500">{{ $records->count() }} Records</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Sl No.</th>
                    <th class="px-4 py-3">Labour Code</th>
                    <th class="px-4 py-3">Employee Name</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Day</th>
                    <th class="px-4 py-3 text-center">Status</th>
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
                    <td class="px-4 py-2.5 font-mono text-xs text-slate-500">{{ $rec->labour?->labour_code ?? '-' }}</td>
                    <td class="px-4 py-2.5 font-medium text-slate-800">{{ $rec->labour?->name ?? 'N/A' }}</td>
                    <td class="px-4 py-2.5 text-slate-600">{{ $rec->attendance_date->format('d M Y') }}</td>
                    <td class="px-4 py-2.5 text-slate-500">{{ $rec->attendance_date->format('l') }}</td>
                    <td class="px-4 py-2.5 text-center"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badge }}">{{ $rec->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No attendance records found for this filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
