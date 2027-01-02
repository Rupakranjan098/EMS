@extends('layouts.app')

@section('title', 'Attendance')
@section('page_title', 'Project Attendance Register')

@section('content')
<div class="rounded-3xl bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white p-6 shadow-xl mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Project Attendance Register</h2>
        <p class="text-xs sm:text-sm text-blue-100/80 mt-1">Select a project and mark daily attendance (P / A / H) with auto-save.</p>
    </div>
    <a href="{{ route('project-reports.weekly') }}" class="px-5 py-2.5 rounded-full bg-white/10 border border-white/20 text-white text-xs font-semibold hover:bg-white/20 transition self-start sm:self-auto">
        View Weekly Reports &rarr;
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <form method="GET" action="{{ route('project-attendance.index') }}" class="flex flex-wrap items-center gap-3">
        <label class="text-sm font-medium text-slate-700">Project:</label>
        <select name="project_id" onchange="this.form.submit()" class="w-full sm:w-auto rounded-xl border border-slate-300 px-3.5 py-2 text-sm sm:min-w-[240px]">
            @forelse($projects as $p)
                <option value="{{ $p->id }}" @selected($project && $project->id === $p->id)>{{ $p->project_name }} ({{ $p->start_date->format('d M') }} - {{ $p->end_date->format('d M Y') }})</option>
            @empty
                <option value="">No Projects Found</option>
            @endforelse
        </select>
    </form>

    @if($project && auth()->user()->isAdmin() && $availableLabours->count() > 0)
    <form method="POST" action="{{ route('projects.assign-labour', $project) }}" class="flex items-center gap-2">
        @csrf
        <input type="hidden" name="mode" value="existing">
        <input type="hidden" name="assignment_date" value="{{ date('Y-m-d') }}">
        <input type="hidden" name="labour_status" value="active">
        <select name="labour_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <option value="">+ Add Employee to Project...</option>
            @foreach($availableLabours as $al)
                <option value="{{ $al->id }}">{{ $al->name }} (₹{{ number_format($al->daily_wage, 0) }})</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-semibold">Add</button>
    </form>
    @endif
</div>

@if($project)
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-2">
        <div class="text-sm font-bold text-slate-800">
            {{ $project->project_name }} &mdash; {{ $project->start_date->format('d M Y') }} to {{ $project->end_date->format('d M Y') }}
        </div>
        <div class="flex items-center gap-3 text-xs">
            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 font-bold">P = Present</span>
            <span class="px-2 py-0.5 rounded bg-red-100 text-red-700 font-bold">A = Absent</span>
            <span class="px-2 py-0.5 rounded bg-orange-100 text-orange-700 font-bold">H = Half Day</span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs border-collapse">
            <thead class="bg-slate-50 text-slate-700 border-b border-slate-300">
                <tr>
                    <th class="px-2 py-2.5 text-center border-r border-slate-200 w-10 sticky left-0 z-20 bg-slate-50">#</th>
                    <th class="px-3 py-2.5 text-left border-r border-slate-300 min-w-[110px] sm:min-w-[150px] sticky left-10 z-20 bg-slate-50">Employee Name</th>
                    @foreach($dates as $dt)
                    <th class="px-1.5 py-2 text-center border-r border-slate-200 min-w-[56px] whitespace-nowrap">
                        <div class="font-bold">{{ \Carbon\Carbon::parse($dt['date'])->format('d M') }}</div>
                        <div class="text-[10px] font-normal text-slate-400">{{ $dt['day_short'] }}</div>
                    </th>
                    @endforeach
                    <th class="px-2 py-2 text-center border-r border-slate-200 bg-emerald-50 text-emerald-700 font-bold">P</th>
                    <th class="px-2 py-2 text-center border-r border-slate-200 bg-red-50 text-red-700 font-bold">A</th>
                    <th class="px-2 py-2 text-center bg-orange-50 text-orange-700 font-bold">H</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($labours as $idx => $labour)
                <tr class="hover:bg-slate-50/60" data-row="{{ $labour->id }}">
                    <td class="px-2 py-2 text-center border-r border-slate-200 text-slate-500 sticky left-0 z-10 bg-white">{{ $idx + 1 }}</td>
                    <td class="px-3 py-2 border-r border-slate-300 font-semibold text-slate-800 whitespace-nowrap sticky left-10 z-10 bg-white">{{ $labour->name }}</td>
                    @foreach($dates as $dt)
                    @php
                        $val = $attendanceMap[$labour->id][$dt['date']] ?? '';
                        $cls = match($val) {
                            'P' => 'bg-emerald-500 text-white font-bold',
                            'A' => 'bg-red-500 text-white font-bold',
                            'H' => 'bg-amber-500 text-white font-bold',
                            default => 'bg-slate-50 text-slate-400',
                        };
                    @endphp
                    <td class="p-1 text-center border-r border-slate-200">
                        <select onchange="saveProjCell(this, {{ $project->id }}, {{ $labour->id }}, '{{ $dt['date'] }}')"
                                class="appearance-none w-full h-8 text-center rounded-lg cursor-pointer border-0 focus:ring-2 focus:ring-blue-500 text-xs {{ $cls }}">
                            <option value="" @selected($val === '')>-</option>
                            <option value="P" @selected($val === 'P')>P</option>
                            <option value="A" @selected($val === 'A')>A</option>
                            <option value="H" @selected($val === 'H')>H</option>
                        </select>
                    </td>
                    @endforeach
                    @php $lt = $labourTotals[$labour->id]; @endphp
                    <td class="px-2 py-2 text-center border-r border-slate-200 font-bold text-emerald-700 bg-emerald-50/40" data-p>{{ $lt['P'] }}</td>
                    <td class="px-2 py-2 text-center border-r border-slate-200 font-bold text-red-700 bg-red-50/40" data-a>{{ $lt['A'] }}</td>
                    <td class="px-2 py-2 text-center font-bold text-orange-700 bg-orange-50/40" data-h>{{ $lt['H'] }}</td>
                </tr>
                @empty
                <tr><td colspan="{{ count($dates) + 5 }}" class="px-4 py-8 text-center text-slate-400">No labours assigned to this project yet. Use the dropdown above to add labours.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const cellStyles = {
        'P': 'bg-emerald-500 text-white font-bold',
        'A': 'bg-red-500 text-white font-bold',
        'H': 'bg-amber-500 text-white font-bold',
        '': 'bg-slate-50 text-slate-400'
    };

    async function saveProjCell(el, projectId, labourId, date) {
        const status = el.value;
        el.disabled = true;
        try {
            const res = await fetch("{{ route('project-attendance.mark-cell') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ project_id: projectId, labour_id: labourId, attendance_date: date, status: status || null })
            });
            const data = await res.json();
            if (data.success) {
                el.className = `appearance-none w-full h-8 text-center rounded-lg cursor-pointer border-0 focus:ring-2 focus:ring-blue-500 text-xs ${cellStyles[status] || cellStyles['']}`;
                const row = document.querySelector(`tr[data-row="${labourId}"]`);
                if (row && data.totals) {
                    row.querySelector('[data-p]').textContent = data.totals.P;
                    row.querySelector('[data-a]').textContent = data.totals.A;
                    row.querySelector('[data-h]').textContent = data.totals.H;
                }
                showToast('Saved', 'success');
            }
        } catch (e) {
            showToast('Error saving attendance', 'error');
        } finally {
            el.disabled = false;
        }
    }
</script>
@endpush
