@extends('layouts.app')

@section('title', 'Project Management')
@section('page_title', 'Project Management')

@section('content')
<div class="rounded-3xl bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white p-6 shadow-xl mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Project Management</h2>
        <p class="text-xs sm:text-sm text-blue-100/80 mt-1">Create projects, set custom date ranges, and assign employees.</p>
    </div>
    @if(auth()->user()->isAdmin())
    <button onclick="openAddProjectModal()" class="px-5 py-2.5 rounded-full bg-white text-slate-900 text-xs font-bold shadow-sm hover:bg-blue-50 transition self-start sm:self-auto">
        + Create Project
    </button>
    @endif
</div>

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

    <div class="p-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($projects as $project)
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <a href="{{ route('projects.show', $project) }}" class="text-base font-bold text-slate-900 hover:text-blue-600 transition">{{ $project->project_name }}</a>
                        <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $project->project_location ?? 'No location' }}
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold shrink-0 {{ $project->status === 'active' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/20' }}">
                        {{ ucfirst($project->status) }}
                    </span>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-2 gap-3 text-xs">
                    <div class="bg-slate-50 rounded-xl p-2.5">
                        <span class="text-slate-400 block">Period</span>
                        <span class="font-semibold text-slate-700">{{ $project->start_date->format('d M') }} – {{ $project->end_date->format('d M Y') }}</span>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-2.5">
                        <span class="text-slate-400 block">Employees</span>
                        <span class="font-semibold text-slate-700">{{ $project->labours_count }} Assigned</span>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('project-attendance.index', ['project_id' => $project->id]) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white transition">Attendance</a>
                    <a href="{{ route('projects.show', $project) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 transition">Details</a>
                </div>
                @if(auth()->user()->isAdmin())
                <div class="flex items-center gap-1.5">
                    <button onclick='openEditProjectModal(@json($project))' class="px-2.5 py-1.5 rounded-lg text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 transition">Edit</button>
                    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Delete project {{ $project->project_name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 transition">Delete</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center text-slate-400 text-sm">No projects found.</div>
        @endforelse
    </div>
</div>

@if(auth()->user()->isAdmin())
<div id="projectModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-xl overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white flex items-center justify-between">
            <h3 id="pModalTitle" class="text-base font-bold">Create Project</h3>
            <button onclick="closeProjectModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none">&times;</button>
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
