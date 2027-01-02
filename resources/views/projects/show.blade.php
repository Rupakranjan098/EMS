@extends('layouts.app')

@section('title', $project->project_name)
@section('page_title', 'Project Details')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <a href="{{ route('projects.index') }}" class="text-sm font-medium text-blue-600 hover:underline">&larr; Back to Projects</a>
    <div class="flex gap-2">
        <a href="{{ route('project-attendance.index', ['project_id' => $project->id]) }}" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-semibold">Mark Attendance</a>
        <a href="{{ route('project-reports.weekly', ['project_id' => $project->id]) }}" class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 px-4 py-2 text-sm font-medium">Weekly Reports</a>
    </div>
</div>

<!-- Project Info -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h2 class="text-2xl font-bold text-slate-900">{{ $project->project_name }}</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $project->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                    {{ ucfirst($project->status) }}
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">{{ $project->project_code }} &bull; {{ $project->project_location ?? 'No location' }}</p>
        </div>
        <div class="flex gap-6 text-sm">
            <div><span class="text-xs text-slate-400 block">Start Date</span><span class="font-semibold">{{ $project->start_date->format('d M Y') }}</span></div>
            <div><span class="text-xs text-slate-400 block">End Date</span><span class="font-semibold">{{ $project->end_date->format('d M Y') }}</span></div>
            <div><span class="text-xs text-slate-400 block">Total Weeks</span><span class="font-semibold">{{ count($weeks) }}</span></div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Assigned Employees -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-base font-semibold text-slate-900">Assigned Employees ({{ $project->labours->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Sl No</th>
                        <th class="px-4 py-3">Employee Name</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Assigned Date</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        @if(auth()->user()->isAdmin())<th class="px-4 py-3 text-right">Action</th>@endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($project->labours as $idx => $labour)
                    <tr>
                        <td class="px-4 py-3 text-slate-500">{{ $idx + 1 }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $labour->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $labour->phone ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ \Carbon\Carbon::parse($labour->pivot->assignment_date)->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $labour->pivot->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($labour->pivot->status) }}
                            </span>
                        </td>
                        @if(auth()->user()->isAdmin())
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('projects.remove-labour', [$project, $labour]) }}" onsubmit="return confirm('Remove {{ $labour->name }} from this project?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-red-600 hover:underline">Remove</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">No labours assigned yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Employee to Project -->
    @if(auth()->user()->isAdmin())
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <h3 class="text-base font-semibold text-slate-900 mb-3">Add Employee to Project</h3>
        <div class="flex gap-2 mb-4">
            <button type="button" onclick="toggleAddMode('existing')" id="btnExisting" class="flex-1 py-1.5 text-xs font-semibold rounded-lg bg-blue-600 text-white">Existing Employee</button>
            <button type="button" onclick="toggleAddMode('new')" id="btnNew" class="flex-1 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 text-slate-700">New Employee</button>
        </div>

        <form method="POST" action="{{ route('projects.assign-labour', $project) }}" id="existingForm" class="space-y-3">
            @csrf
            <input type="hidden" name="mode" value="existing">
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-medium text-slate-600">Select Employees *</label>
                    <button type="button" onclick="document.querySelectorAll('.assign-chk').forEach(c => c.checked = !c.checked)" class="text-[11px] font-semibold text-blue-600 hover:underline">Toggle All</button>
                </div>
                <div class="max-h-48 overflow-y-auto rounded-xl border border-slate-200 p-2 space-y-1.5 bg-slate-50/50">
                    @forelse($availableLabours as $al)
                        <label class="flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-white cursor-pointer text-xs">
                            <input type="checkbox" name="labour_ids[]" value="{{ $al->id }}" class="assign-chk rounded text-blue-600 focus:ring-blue-500">
                            <span class="font-medium text-slate-800">{{ $al->name }}</span>
                            @if($al->work_type)<span class="text-[10px] text-slate-400">({{ $al->work_type }})</span>@endif
                        </label>
                    @empty
                        <div class="text-xs text-slate-400 text-center py-3">All active employees are already assigned.</div>
                    @endforelse
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Assignment Date *</label>
                <input type="date" name="assignment_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select name="labour_status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white py-2 text-sm font-semibold">Assign Employee</button>
        </form>

        <form method="POST" action="{{ route('projects.assign-labour', $project) }}" id="newForm" class="space-y-3 hidden">
            @csrf
            <input type="hidden" name="mode" value="new">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Employee Name *</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Phone Number</label>
                <input type="text" name="phone" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Daily Wage (Optional)</label>
                <input type="number" step="0.01" name="daily_wage" value="600" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Joining Date *</label>
                    <input type="date" name="joining_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-2 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Assign Date *</label>
                    <input type="date" name="assignment_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-2 py-2 text-xs">
                </div>
            </div>
            <input type="hidden" name="labour_status" value="active">
            <button type="submit" class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white py-2 text-sm font-semibold">Create &amp; Assign</button>
        </form>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function toggleAddMode(mode) {
        const existingForm = document.getElementById('existingForm');
        const newForm = document.getElementById('newForm');
        const btnExisting = document.getElementById('btnExisting');
        const btnNew = document.getElementById('btnNew');
        if (mode === 'new') {
            existingForm.classList.add('hidden');
            newForm.classList.remove('hidden');
            btnNew.className = 'flex-1 py-1.5 text-xs font-semibold rounded-lg bg-blue-600 text-white';
            btnExisting.className = 'flex-1 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 text-slate-700';
        } else {
            newForm.classList.add('hidden');
            existingForm.classList.remove('hidden');
            btnExisting.className = 'flex-1 py-1.5 text-xs font-semibold rounded-lg bg-blue-600 text-white';
            btnNew.className = 'flex-1 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 text-slate-700';
        }
    }
</script>
@endpush
