@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@push('styles')
<style>
    @keyframes float3d {
        0%, 100% { transform: translateY(0px) rotate(var(--r, 0deg)); }
        50% { transform: translateY(-10px) rotate(var(--r, 0deg)); }
    }
    .float-tile-1 { --r: -12deg; animation: float3d 3.4s ease-in-out infinite; }
    .float-tile-2 { --r: 6deg; animation: float3d 3.8s ease-in-out 0.5s infinite; }
    .float-tile-3 { --r: 12deg; animation: float3d 3.2s ease-in-out 1s infinite; }
</style>
@endpush

@section('content')
<!-- Hero Banner -->
<div class="rounded-3xl bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white p-6 sm:p-8 shadow-xl mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
    <div>
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ auth()->user()->name }}</h2>
        <p class="text-sm text-blue-100/80 mt-1.5">{{ $activeProjectsCount }} active {{ \Illuminate\Support\Str::plural('project', $activeProjectsCount) }} &bull; {{ $activeLabour }} active employees on your account.</p>
        <div class="mt-5 flex flex-wrap items-center gap-2.5">
            <a href="{{ route('labours.index') }}" class="px-4 py-2 rounded-full bg-white text-slate-900 text-xs font-bold shadow-sm hover:bg-blue-50 transition">+ Add Employee</a>
            <a href="{{ route('project-attendance.index') }}" class="px-4 py-2 rounded-full bg-white/10 border border-white/20 text-white text-xs font-semibold hover:bg-white/20 transition">Mark Attendance</a>
            <a href="{{ route('project-reports.weekly') }}" class="px-4 py-2 rounded-full bg-white/10 border border-white/20 text-white text-xs font-semibold hover:bg-white/20 transition">Weekly Reports</a>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <!-- 3D Floating Icon Tiles -->
        <div class="hidden xl:flex items-center gap-2 mr-2">
            <div class="w-12 h-12 rounded-2xl bg-white text-blue-600 shadow-2xl flex items-center justify-center float-tile-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-white text-indigo-600 shadow-2xl flex items-center justify-center float-tile-2">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-white text-emerald-600 shadow-2xl flex items-center justify-center float-tile-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:min-w-[280px]">
            <div class="rounded-2xl bg-white/10 border border-white/15 backdrop-blur-sm p-4 shadow-lg">
                <div class="text-xs text-blue-200">Present Today</div>
                <div class="text-2xl font-extrabold mt-1">{{ $presentToday }}</div>
                <div class="text-[11px] text-emerald-300 mt-1">{{ $activeLabour }} active</div>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/15 backdrop-blur-sm p-4 shadow-lg">
                <div class="text-xs text-blue-200">Monthly Rate</div>
                <div class="text-2xl font-extrabold mt-1">{{ $monthlyAttendancePercentage }}%</div>
                <div class="text-[11px] text-blue-200 mt-1">Attendance &rarr;</div>
            </div>
        </div>
    </div>
</div>

<!-- Top 4 Clean Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm relative overflow-hidden">
        <div class="flex items-center gap-2.5 text-xs font-semibold text-slate-600">
            <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </span>
            Active Employees
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mt-3">{{ $activeLabour }}</div>
        <div class="text-xs text-emerald-600 font-medium mt-1">&uarr; {{ $totalLabour }} total registered</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm relative overflow-hidden">
        <div class="flex items-center gap-2.5 text-xs font-semibold text-slate-600">
            <span class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </span>
            Active Projects
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mt-3">{{ $activeProjectsCount }}</div>
        <div class="text-xs text-emerald-600 font-medium mt-1">&uarr; {{ $projectsList->count() }} recent projects</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm relative overflow-hidden">
        <div class="flex items-center gap-2.5 text-xs font-semibold text-slate-600">
            <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            Present Today
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mt-3">{{ $presentToday }}</div>
        <div class="text-xs text-slate-500 mt-1">{{ $monthlyAttendancePercentage }}% monthly rate</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm relative overflow-hidden">
        <div class="flex items-center gap-2.5 text-xs font-semibold text-slate-600">
            <span class="w-8 h-8 rounded-xl bg-red-100 text-red-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            Absent / Half Day
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mt-3">{{ $absentToday }} <span class="text-base font-semibold text-orange-500">/ {{ $halfDayToday }}</span></div>
        <div class="text-xs text-slate-500 mt-1">Absent / Half Day today</div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left 2 Columns -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Your Projects Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-900">Your Projects</h2>
                <a href="{{ route('projects.index') }}" class="text-xs font-medium text-blue-600 hover:underline">View all</a>
            </div>
            <div class="space-y-3">
                @forelse($projectsList as $proj)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl border border-slate-100 hover:bg-slate-50/70 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                        </div>
                        <div>
                            <a href="{{ route('projects.show', $proj) }}" class="text-sm font-semibold text-slate-900 hover:text-blue-600">{{ $proj->project_name }}</a>
                            <div class="text-xs text-slate-400">{{ $proj->project_location ?? 'Site' }} &bull; {{ $proj->labours_count }} employees</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="text-slate-500">{{ $proj->start_date->format('d M') }} – {{ $proj->end_date->format('d M Y') }}</span>
                        <span class="px-2.5 py-0.5 rounded-full font-semibold {{ $proj->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">
                            &bull; {{ ucfirst($proj->status) }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center py-6 text-sm text-slate-400">No projects yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Employee Overview Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-900">Your Employees (This Month)</h2>
                <a href="{{ route('labours.index') }}" class="text-xs font-medium text-blue-600 hover:underline">View all</a>
            </div>
            <div class="space-y-2.5">
                @forelse($labourOverview as $emp)
                <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 hover:bg-slate-50/70 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr($emp->name, 0, 2)) }}
                        </div>
                        <div>
                            <a href="{{ route('labours.show', $emp) }}" class="text-sm font-semibold text-slate-900 hover:text-blue-600">{{ $emp->name }}</a>
                            <div class="text-xs text-slate-400">₹{{ number_format($emp->daily_wage, 0) }}/day</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-xs font-semibold">
                        <span class="text-emerald-600">P: {{ $emp->present_count }}</span>
                        <span class="text-red-600">A: {{ $emp->absent_count }}</span>
                        <span class="text-orange-600">H: {{ $emp->half_day_count }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-6 text-sm text-slate-400">No active employees.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="space-y-6">
        <!-- Today's Summary -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-900">Today's Summary</h2>
                <a href="{{ route('project-attendance.index') }}" class="text-xs font-medium text-blue-600 hover:underline">Mark Attendance</a>
            </div>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center p-2.5 rounded-xl bg-emerald-50/60">
                    <span class="text-emerald-800 font-medium">Present</span>
                    <span class="font-bold text-emerald-700">{{ $presentToday }}</span>
                </div>
                <div class="flex justify-between items-center p-2.5 rounded-xl bg-red-50/60">
                    <span class="text-red-800 font-medium">Absent</span>
                    <span class="font-bold text-red-700">{{ $absentToday }}</span>
                </div>
                <div class="flex justify-between items-center p-2.5 rounded-xl bg-orange-50/60">
                    <span class="text-orange-800 font-medium">Half Day</span>
                    <span class="font-bold text-orange-700">{{ $halfDayToday }}</span>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-900">Recent Activity</h2>
                <a href="{{ route('project-reports.weekly') }}" class="text-xs font-medium text-blue-600 hover:underline">Weekly Reports</a>
            </div>
            <div class="space-y-2.5">
                @forelse($recentActivity->take(6) as $act)
                <div class="flex items-center justify-between text-xs py-1.5 border-b border-slate-100 last:border-0">
                    <div>
                        <span class="font-semibold text-slate-800">{{ $act->labour?->name ?? 'N/A' }}</span>
                        <span class="text-slate-400 block">{{ $act->attendance_date->format('d M Y') }}</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full font-bold {{ $act->status === 'P' ? 'bg-emerald-100 text-emerald-700' : ($act->status === 'A' ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700') }}">
                        {{ $act->status }}
                    </span>
                </div>
                @empty
                <div class="text-center py-6 text-xs text-slate-400">No recent attendance activity.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
