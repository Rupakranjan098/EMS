@extends('layouts.app')

@section('title', 'Attendance Register')
@section('page_title', 'Digital Attendance Register')

@push('styles')
<style>
    .register-wrap { max-height: 72vh; overflow: auto; }
    .sticky-col-sl { position: sticky; left: 0; z-index: 20; background: #fff; }
    .sticky-col-name { position: sticky; left: 48px; z-index: 20; background: #fff; box-shadow: 2px 0 5px -2px rgba(0,0,0,0.08); }
    thead .sticky-col-sl, thead .sticky-col-name { z-index: 30; background: #f8fafc; }
    tfoot .sticky-col-sl, tfoot .sticky-col-name { z-index: 30; background: #f1f5f9; }
</style>
@endpush

@section('content')
<!-- Filter & Action Bar -->
<div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-4 no-print">
    <form method="GET" action="{{ route('attendance.register') }}" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Month</label>
            <select name="month" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($m === $month)>{{ \Carbon\Carbon::create(null, $m)->format('F') }}</option>
                @endfor
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Year</label>
            <select name="year" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" @selected($y === $year)>{{ $y }}</option>
                @endfor
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Search Employee</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Employee name..." class="rounded-xl border border-slate-300 px-3 py-2 text-sm w-44">
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Weekly Off Filter</label>
            <select name="weekly_off" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">All</option>
                @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                    <option value="{{ $day }}" @selected($weeklyOffFilter === $day)>{{ $day }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-semibold transition">Apply</button>

        <div class="ml-auto flex flex-wrap items-center gap-2">
            <a href="{{ route('reports.export.excel', ['type' => 'monthly', 'month' => $month, 'year' => $year]) }}" class="rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-3.5 py-2 text-sm font-medium transition">Export Excel</a>
            <a href="{{ route('reports.export.pdf', ['type' => 'monthly', 'month' => $month, 'year' => $year]) }}" class="rounded-xl border border-red-300 bg-red-50 hover:bg-red-100 text-red-700 px-3.5 py-2 text-sm font-medium transition">Export PDF</a>
            <button type="button" onclick="window.print()" class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 px-3.5 py-2 text-sm font-medium transition">Print</button>
        </div>
    </form>

    <!-- Legend -->
    <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-4 text-xs">
        <span class="font-semibold text-slate-600">Legend:</span>
        <span class="inline-flex items-center gap-1.5"><span class="w-5 h-5 rounded bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center">P</span> Present</span>
        <span class="inline-flex items-center gap-1.5"><span class="w-5 h-5 rounded bg-red-100 text-red-700 font-bold flex items-center justify-center">A</span> Absent</span>
        <span class="inline-flex items-center gap-1.5"><span class="w-5 h-5 rounded bg-slate-200 text-slate-700 font-bold flex items-center justify-center">W</span> Weekly Off</span>
        <span class="inline-flex items-center gap-1.5"><span class="w-5 h-5 rounded bg-orange-100 text-orange-700 font-bold flex items-center justify-center">H</span> Half Day</span>
        <span class="inline-flex items-center gap-1.5"><span class="w-5 h-5 rounded bg-purple-100 text-purple-700 font-bold flex items-center justify-center">L</span> Leave</span>
        @if(auth()->user()->isAdmin())
            <span class="ml-auto text-slate-400 italic">Click any cell to mark or edit attendance (auto-saves)</span>
        @endif
    </div>
</div>

<!-- Register Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-200 flex items-center justify-between bg-slate-50">
        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">
            Attendance Register &mdash; {{ \Carbon\Carbon::create($year, $month)->format('F Y') }}
        </h2>
        <span class="text-xs text-slate-500">{{ $labours->count() }} Active Employees</span>
    </div>

    <div class="register-wrap">
        <table class="w-full text-xs border-collapse">
            <thead class="sticky top-0 z-20 bg-slate-50 text-slate-700 border-b border-slate-300">
                <tr>
                    <th class="sticky-col-sl w-12 min-w-[48px] px-2 py-2.5 text-center border-r border-slate-200 font-bold">Sl No.</th>
                    <th class="sticky-col-name min-w-[160px] px-3 py-2.5 text-left border-r border-slate-300 font-bold">Employee Name</th>
                    @foreach($dates as $dt)
                    <th class="min-w-[46px] px-1 py-2 text-center border-r border-slate-200 {{ $dt['is_sunday'] ? 'bg-amber-50 text-amber-800' : '' }}">
                        <div class="font-bold">{{ $dt['label'] }}</div>
                        <div class="text-[10px] font-normal text-slate-500">{{ $dt['day_short'] }}</div>
                    </th>
                    @endforeach
                    <th class="min-w-[52px] px-2 py-2 text-center border-r border-slate-200 bg-emerald-50 text-emerald-700 font-bold">Total P</th>
                    <th class="min-w-[52px] px-2 py-2 text-center border-r border-slate-200 bg-red-50 text-red-700 font-bold">Total A</th>
                    <th class="min-w-[52px] px-2 py-2 text-center border-r border-slate-200 bg-slate-100 text-slate-700 font-bold">Total W</th>
                    <th class="min-w-[52px] px-2 py-2 text-center border-r border-slate-200 bg-orange-50 text-orange-700 font-bold">Total H</th>
                    <th class="min-w-[52px] px-2 py-2 text-center bg-purple-50 text-purple-700 font-bold">Total L</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($labours as $idx => $labour)
                <tr class="hover:bg-slate-50/70" data-labour-row="{{ $labour->id }}">
                    <td class="sticky-col-sl px-2 py-2 text-center border-r border-slate-200 font-medium text-slate-500">{{ $idx + 1 }}</td>
                    <td class="sticky-col-name px-3 py-2 border-r border-slate-300 whitespace-nowrap">
                        <a href="{{ route('labours.show', $labour) }}" class="font-semibold text-blue-600 hover:underline">{{ $labour->name }}</a>
                        <span class="block text-[10px] text-slate-400">Off: {{ $labour->weekly_off_day }}</span>
                    </td>

                    @foreach($dates as $dt)
                    @php
                        $val = $attendanceMap[$labour->id][$dt['date']] ?? '';
                        $isWeeklyOff = $dt['day_full'] === $labour->weekly_off_day;
                        $cellClass = match($val) {
                            'P' => 'bg-emerald-100 text-emerald-800 font-bold',
                            'A' => 'bg-red-100 text-red-800 font-bold',
                            'W' => 'bg-slate-200 text-slate-700 font-bold',
                            'H' => 'bg-orange-100 text-orange-800 font-bold',
                            'L' => 'bg-purple-100 text-purple-800 font-bold',
                            default => $isWeeklyOff ? 'bg-amber-50/70 text-slate-400' : 'bg-white text-slate-400',
                        };
                    @endphp
                    <td class="p-0.5 text-center border-r border-slate-200 {{ $isWeeklyOff ? 'ring-1 ring-inset ring-amber-200' : '' }}">
                        @if(auth()->user()->isAdmin())
                        <select onchange="saveCell(this, {{ $labour->id }}, '{{ $dt['date'] }}')"
                                class="w-full h-8 text-center rounded cursor-pointer border-0 focus:ring-2 focus:ring-blue-500 text-xs {{ $cellClass }}">
                            <option value="" @selected($val === '')>-</option>
                            <option value="P" @selected($val === 'P')>P</option>
                            <option value="A" @selected($val === 'A')>A</option>
                            <option value="W" @selected($val === 'W')>W</option>
                            <option value="H" @selected($val === 'H')>H</option>
                            <option value="L" @selected($val === 'L')>L</option>
                        </select>
                        @else
                        <span class="inline-flex items-center justify-center w-full h-8 rounded {{ $cellClass }}">{{ $val ?: '-' }}</span>
                        @endif
                    </td>
                    @endforeach

                    @php $lt = $labourTotals[$labour->id]; @endphp
                    <td class="px-2 py-2 text-center border-r border-slate-200 font-bold text-emerald-700 bg-emerald-50/40" data-total-p>{{ $lt['P'] }}</td>
                    <td class="px-2 py-2 text-center border-r border-slate-200 font-bold text-red-700 bg-red-50/40" data-total-a>{{ $lt['A'] }}</td>
                    <td class="px-2 py-2 text-center border-r border-slate-200 font-bold text-slate-700 bg-slate-50" data-total-w>{{ $lt['W'] }}</td>
                    <td class="px-2 py-2 text-center border-r border-slate-200 font-bold text-orange-700 bg-orange-50/40" data-total-h>{{ $lt['H'] }}</td>
                    <td class="px-2 py-2 text-center font-bold text-purple-700 bg-purple-50/40" data-total-l>{{ $lt['L'] }}</td>
                </tr>
                @empty
                <tr><td colspan="{{ count($dates) + 7 }}" class="px-4 py-8 text-center text-slate-400">No active labours found.</td></tr>
                @endforelse
            </tbody>
            @if($labours->count() > 0)
            <tfoot class="bg-slate-100 border-t-2 border-slate-300 font-bold text-slate-700">
                <tr>
                    <td class="sticky-col-sl px-2 py-2.5 text-center border-r border-slate-200">-</td>
                    <td class="sticky-col-name px-3 py-2.5 text-left border-r border-slate-300">Daily Present (P)</td>
                    @foreach($dates as $dt)
                        <td class="px-1 py-2.5 text-center border-r border-slate-200 text-emerald-700">{{ $dailyTotals[$dt['date']]['P'] }}</td>
                    @endforeach
                    <td colspan="5" class="px-2 py-2.5 text-center text-slate-500">Monthly Totals</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const statusClasses = {
        'P': 'bg-emerald-100 text-emerald-800 font-bold',
        'A': 'bg-red-100 text-red-800 font-bold',
        'W': 'bg-slate-200 text-slate-700 font-bold',
        'H': 'bg-orange-100 text-orange-800 font-bold',
        'L': 'bg-purple-100 text-purple-800 font-bold',
        '': 'bg-white text-slate-400'
    };

    async function saveCell(selectEl, labourId, date) {
        const status = selectEl.value;
        selectEl.disabled = true;

        try {
            const res = await fetch("{{ route('attendance.mark-cell') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    labour_id: labourId,
                    attendance_date: date,
                    status: status || null
                })
            });

            const data = await res.json();
            if (data.success) {
                selectEl.className = `w-full h-8 text-center rounded cursor-pointer border-0 focus:ring-2 focus:ring-blue-500 text-xs ${statusClasses[status] || statusClasses['']}`;
                const row = document.querySelector(`tr[data-labour-row="${labourId}"]`);
                if (row && data.row_totals) {
                    row.querySelector('[data-total-p]').textContent = data.row_totals.P;
                    row.querySelector('[data-total-a]').textContent = data.row_totals.A;
                    row.querySelector('[data-total-w]').textContent = data.row_totals.W;
                    row.querySelector('[data-total-h]').textContent = data.row_totals.H;
                    row.querySelector('[data-total-l]').textContent = data.row_totals.L;
                }
                showToast('Attendance saved', 'success');
            } else {
                showToast('Failed to save attendance', 'error');
            }
        } catch (err) {
            showToast('Network error saving attendance', 'error');
        } finally {
            selectEl.disabled = false;
        }
    }
</script>
@endpush
