@extends('layouts.app')

@section('title', 'Project Management')
@section('page_title', 'Project Management')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
    <div class="p-5 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form method="GET" action="{{ route('projects.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search project name, code, location..."
                   class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm w-64 focus:border-blue-500 outline-none">
            <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 text-sm font-medium">Filter</button>
        </form>

        @if(auth()->user()->isAdmin())
        <button onclick="openAddProjectModal()" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 text-sm font-semibold shadow-sm">
            + Create Project
        </button>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Project ID</th>
                    <th class="px-4 py-3">Project Name</th>
                    <th class="px-4 py-3">Location</th>
                    <th class="px-4 py-3">Start Date</th>
                    <th class="px-4 py-3">End Date</th>
                    <th class="px-4 py-3 text-center">Labours</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($projects as $project)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $project->project_code }}</td>
                    <td class="px-4 py-3 font-semibold">
                        <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:underline">{{ $project->project_name }}</a>
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $project->project_location ?? '-' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $project->start_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $project->end_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-center font-semibold text-slate-700">{{ $project->labours_count }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $project->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="{{ route('projects.show', $project) }}" class="text-xs font-medium text-slate-600 hover:text-blue-600">Details</a>
                        <a href="{{ route('project-attendance.index', ['project_id' => $project->id]) }}" class="text-xs font-medium text-emerald-600 hover:underline">Attendance</a>
                        @if(auth()->user()->isAdmin())
                        <button onclick='openEditProjectModal(@json($project))' class="text-xs font-medium text-blue-600 hover:underline">Edit</button>
                        <form method="POST" action="{{ route('projects.toggle-status', $project) }}" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-xs font-medium text-orange-600 hover:underline">
                                {{ $project->status === 'active' ? 'Complete' : 'Activate' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Delete project {{ $project->project_name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-medium text-red-600 hover:underline">Delete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-4 py-8 text-center text-slate-400">No projects found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div id="projectModal" class="fixed inset-0 bg-slate-900/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 id="pModalTitle" class="text-lg font-semibold text-slate-900">Create Project</h3>
            <button onclick="closeProjectModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>
        <form id="projectForm" method="POST" action="{{ route('projects.store') }}" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="pFormMethod" value="POST">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Project ID (Auto)</label>
                    <input type="text" id="p_code" value="{{ $nextCode }}" readonly class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Project Name *</label>
                    <input type="text" name="project_name" id="p_name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Location</label>
                    <input type="text" name="project_location" id="p_location" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status *</label>
                    <select name="status" id="p_status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Start Date *</label>
                    <input type="date" name="start_date" id="p_start" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">End Date *</label>
                    <input type="date" name="end_date" id="p_end" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <textarea name="description" id="p_desc" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="pt-3 flex justify-end gap-3 border-t border-slate-100">
                <button type="button" onclick="closeProjectModal()" class="rounded-xl border border-slate-300 px-4 py-2 text-sm">Cancel</button>
                <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 text-sm font-semibold">Save Project</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const pModal = document.getElementById('projectModal');
    function openAddProjectModal() {
        document.getElementById('pModalTitle').textContent = 'Create Project';
        document.getElementById('projectForm').action = "{{ route('projects.store') }}";
        document.getElementById('pFormMethod').value = 'POST';
        document.getElementById('p_code').value = "{{ $nextCode }}";
        document.getElementById('p_name').value = '';
        document.getElementById('p_location').value = '';
        document.getElementById('p_start').value = "{{ date('Y-m-01') }}";
        document.getElementById('p_end').value = "{{ date('Y-m-16') }}";
        document.getElementById('p_status').value = 'active';
        document.getElementById('p_desc').value = '';
        pModal.classList.remove('hidden'); pModal.classList.add('flex');
    }
    function openEditProjectModal(p) {
        document.getElementById('pModalTitle').textContent = 'Edit Project: ' + p.project_name;
        document.getElementById('projectForm').action = `/projects/${p.id}`;
        document.getElementById('pFormMethod').value = 'PUT';
        document.getElementById('p_code').value = p.project_code;
        document.getElementById('p_name').value = p.project_name;
        document.getElementById('p_location').value = p.project_location || '';
        document.getElementById('p_start').value = p.start_date ? p.start_date.substring(0, 10) : '';
        document.getElementById('p_end').value = p.end_date ? p.end_date.substring(0, 10) : '';
        document.getElementById('p_status').value = p.status;
        document.getElementById('p_desc').value = p.description || '';
        pModal.classList.remove('hidden'); pModal.classList.add('flex');
    }
    function closeProjectModal() {
        pModal.classList.add('hidden'); pModal.classList.remove('flex');
    }
</script>
@endpush
