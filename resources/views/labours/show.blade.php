@extends('layouts.app')

@section('title', $labour->name . ' - Profile')
@section('page_title', 'Employee Details')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <a href="{{ route('labours.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">&larr; Back to Employee List</a>
    <form method="GET" action="{{ route('labours.show', $labour) }}" class="flex items-center gap-2">
        <select name="month" class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" @selected($m === $month)>{{ \Carbon\Carbon::create(null, $m)->format('F') }}</option>
            @endfor
        </select>
        <select name="year" class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
            @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                <option value="{{ $y }}" @selected($y === $year)>{{ $y }}</option>
            @endfor
        </select>
        <button type="submit" class="rounded-xl bg-slate-800 text-white px-3.5 py-1.5 text-sm font-medium">View</button>
    </form>
</div>

<!-- Profile Header -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h2 class="text-2xl font-bold text-slate-900">{{ $labour->name }}</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $labour->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                    {{ ucfirst($labour->status) }}
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">{{ $labour->labour_code }} &bull; {{ $labour->work_type ?? 'General Labour' }}</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div><span class="text-slate-400 block text-xs">Phone</span><span class="font-medium">{{ $labour->phone ?? '-' }}</span></div>
            <div><span class="text-slate-400 block text-xs">Joining Date</span><span class="font-medium">{{ $labour->joining_date->format('d M Y') }}</span></div>
            <div><span class="text-slate-400 block text-xs">Daily Wage</span><span class="font-medium">₹{{ number_format($labour->daily_wage, 2) }}</span></div>
            <div><span class="text-slate-400 block text-xs">Weekly Off</span><span class="font-medium">{{ $labour->weekly_off_day }}</span></div>
        </div>
    </div>
    @if($labour->address || $labour->details)
    <div class="mt-4 pt-4 border-t border-slate-100 text-sm text-slate-600 flex flex-wrap gap-6">
        @if($labour->address)<div><span class="font-medium text-slate-700">Address:</span> {{ $labour->address }}</div>@endif
        @if($labour->details)<div><span class="font-medium text-slate-700">Details:</span> {{ $labour->details }}</div>@endif
    </div>
    @endif
</div>

<!-- Monthly Summary Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs text-emerald-600 font-medium">Present (P)</div>
        <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $totals['P'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs text-red-600 font-medium">Absent (A)</div>
        <div class="text-2xl font-bold text-red-600 mt-1">{{ $totals['A'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs text-slate-600 font-medium">Weekly Off (W)</div>
        <div class="text-2xl font-bold text-slate-700 mt-1">{{ $totals['W'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs text-orange-600 font-medium">Half Day (H)</div>
        <div class="text-2xl font-bold text-orange-600 mt-1">{{ $totals['H'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs text-purple-600 font-medium">Leave (L)</div>
        <div class="text-2xl font-bold text-purple-600 mt-1">{{ $totals['L'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs text-blue-600 font-medium">Attendance %</div>
        <div class="text-2xl font-bold text-blue-600 mt-1">{{ $monthlyPercentage }}%</div>
    </div>
</div>

<!-- Attendance Calendar -->
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm mb-6">
    <h3 class="text-base font-semibold text-slate-900 mb-4">Attendance Calendar - {{ \Carbon\Carbon::create($year, $month)->format('F Y') }}</h3>
    <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
        @foreach($calendarDays as $cd)
        @php
            $bg = match($cd['status']) {
                'P' => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                'A' => 'bg-red-50 border-red-200 text-red-700',
                'H' => 'bg-orange-50 border-orange-200 text-orange-700',
                'L' => 'bg-purple-50 border-purple-200 text-purple-700',
                'W' => 'bg-slate-100 border-slate-300 text-slate-700',
                default => $cd['is_weekly_off'] ? 'bg-slate-50 border-slate-200 text-slate-400' : 'bg-white border-slate-200 text-slate-400',
            };
        @endphp
        <div class="rounded-xl border p-2.5 text-center {{ $bg }}">
            <div class="text-[11px] font-medium">{{ $cd['day'] }} {{ $cd['day_name'] }}</div>
            <div class="text-base font-bold mt-1">{{ $cd['status'] ?? '-' }}</div>
        </div>
        @endforeach
    </div>
</div>
@endsection
