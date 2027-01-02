@extends('layouts.app')

@section('title', 'Weekly Off Management')
@section('page_title', 'Weekly Off Management')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
    <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base font-semibold text-slate-900">Employee Weekly Off Schedule</h2>
            <p class="text-xs text-slate-500 mt-0.5">Assign individual weekly off days (Monday to Sunday) for each labour.</p>
        </div>
        <form method="GET" action="{{ route('weekly-offs.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search labour..." class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
            <select name="off_day" class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                <option value="">All Days</option>
                @foreach($days as $d)
                    <option value="{{ $d }}" @selected(request('off_day') === $d)>{{ $d }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 text-white px-4 py-1.5 text-sm font-medium">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Employee ID</th>
                    <th class="px-4 py-3">Employee Name</th>
                    <th class="px-4 py-3">Weekly Off Day</th>
                    <th class="px-4 py-3">Details</th>
                    @if(auth()->user()->isAdmin())
                    <th class="px-4 py-3 text-right">Update</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($labours as $labour)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $labour->labour_code }}</td>
                    <td class="px-4 py-3 font-semibold">
                        <a href="{{ route('labours.show', $labour) }}" class="text-blue-600 hover:underline">{{ $labour->name }}</a>
                    </td>
                    @if(auth()->user()->isAdmin())
                    <td class="px-4 py-3" colspan="3">
                        <form method="POST" action="{{ route('weekly-offs.update', $labour) }}" class="flex flex-wrap items-center gap-3">
                            @csrf @method('PUT')
                            <select name="off_day" class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                                @foreach($days as $d)
                                    <option value="{{ $d }}" @selected($labour->weekly_off_day === $d)>{{ $d }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="details" value="{{ $labour->weeklyOff?->details ?? 'Weekly Holiday' }}" class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm flex-1 min-w-[180px]">
                            <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 text-xs font-semibold">Save</button>
                        </form>
                    </td>
                    @else
                    <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">{{ $labour->weekly_off_day }}</span></td>
                    <td class="px-4 py-3 text-slate-600">{{ $labour->weeklyOff?->details ?? 'Weekly Holiday' }}</td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No labours found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
