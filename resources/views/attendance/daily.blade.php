@extends('layouts.app')

@section('title', 'Daily Attendance')
@section('page_title', 'Daily Attendance Management')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('attendance.daily') }}" class="flex items-center gap-3">
            <label class="text-sm font-medium text-slate-700">Select Date:</label>
            <input type="date" name="date" value="{{ $date }}" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <button type="submit" class="rounded-xl bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 text-sm font-medium">Load</button>
            <span class="text-sm font-semibold text-blue-600">{{ $dayName }}</span>
        </form>

        @if(auth()->user()->isAdmin())
        <button type="button" onclick="markAllPresent()" class="rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 text-sm font-semibold transition">
            Bulk Mark Everyone Present (P)
        </button>
        @endif
    </div>

    <div class="grid grid-cols-5 gap-3 mt-4 pt-4 border-t border-slate-100 text-center text-xs">
        <div class="rounded-xl bg-emerald-50 p-2.5"><span class="font-bold text-emerald-700 text-base block">{{ $summary['P'] }}</span>Present</div>
        <div class="rounded-xl bg-red-50 p-2.5"><span class="font-bold text-red-700 text-base block">{{ $summary['A'] }}</span>Absent</div>
        <div class="rounded-xl bg-slate-100 p-2.5"><span class="font-bold text-slate-700 text-base block">{{ $summary['W'] }}</span>Weekly Off</div>
        <div class="rounded-xl bg-orange-50 p-2.5"><span class="font-bold text-orange-700 text-base block">{{ $summary['H'] }}</span>Half Day</div>
        <div class="rounded-xl bg-purple-50 p-2.5"><span class="font-bold text-purple-700 text-base block">{{ $summary['L'] }}</span>Leave</div>
    </div>
</div>

<form method="POST" action="{{ route('attendance.daily.save') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    @csrf
    <input type="hidden" name="attendance_date" value="{{ $date }}">

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 w-14">Sl No.</th>
                    <th class="px-4 py-3">Employee Name</th>
                    <th class="px-4 py-3">Work Type</th>
                    <th class="px-4 py-3">Weekly Off</th>
                    <th class="px-4 py-3 text-center">Attendance Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($labours as $idx => $labour)
                @php
                    $defaultStatus = $existing[$labour->id] ?? ($labour->weekly_off_day === $dayName ? 'W' : 'P');
                @endphp
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-slate-500">{{ $idx + 1 }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $labour->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $labour->work_type ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $labour->weekly_off_day }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center gap-2">
                            @foreach(['P' => 'Present', 'A' => 'Absent', 'W' => 'Weekly Off', 'H' => 'Half Day', 'L' => 'Leave'] as $code => $label)
                            <label class="inline-flex items-center gap-1 cursor-pointer px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs">
                                <input type="radio" name="attendance[{{ $labour->id }}]" value="{{ $code }}"
                                       @checked($defaultStatus === $code)
                                       @disabled(!auth()->user()->isAdmin())
                                       class="attendance-radio text-blue-600 focus:ring-blue-500">
                                <span class="font-semibold">{{ $code }}</span>
                            </label>
                            @endforeach
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No active labours found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(auth()->user()->isAdmin() && $labours->count() > 0)
    <div class="p-4 border-t border-slate-200 bg-slate-50 flex justify-end">
        <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 text-sm font-semibold shadow-sm transition">
            Save All Attendance
        </button>
    </div>
    @endif
</form>
@endsection

@push('scripts')
<script>
    function markAllPresent() {
        document.querySelectorAll('input.attendance-radio[value="P"]').forEach(radio => {
            radio.checked = true;
        });
        showToast('All labours marked Present. Click Save All Attendance to persist.', 'info');
    }
</script>
@endpush
