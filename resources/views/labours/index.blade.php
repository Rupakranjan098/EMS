@extends('layouts.app')

@section('title', 'Employee Management')
@section('page_title', 'Employee Management')

@section('content')
<div class="rounded-3xl bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white p-6 shadow-xl mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Employee Management</h2>
        <p class="text-xs sm:text-sm text-blue-100/80 mt-1">Manage your team, daily wages, and active status.</p>
    </div>
    @if(auth()->user()->isAdmin())
    <div class="flex flex-wrap gap-2 self-start sm:self-auto">
        <button onclick="openBulkModal()" class="px-4 py-2.5 rounded-full bg-white/15 border border-white/25 text-white text-xs font-bold hover:bg-white/25 transition">
            + Bulk Add
        </button>
        <button onclick="openAddModal()" class="px-5 py-2.5 rounded-full bg-white text-slate-900 text-xs font-bold shadow-sm hover:bg-blue-50 transition">
            + Add Employee
        </button>
    </div>
    @endif
</div>

<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <!-- Header & Filters -->
    <div class="p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form method="GET" action="{{ route('labours.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search employee name..."
                   class="rounded-full border border-slate-300 px-4 py-2 text-sm w-64 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
            <select name="status" class="rounded-full border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 outline-none">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="rounded-full bg-[#0B1739] hover:bg-[#102454] text-white px-5 py-2 text-sm font-semibold transition">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('labours.index') }}" class="text-sm text-slate-500 hover:text-slate-700">Reset</a>
            @endif
        </form>

        @if(auth()->user()->isAdmin())
        <button onclick="openAddModal()" class="inline-flex items-center gap-2 rounded-full bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 text-sm font-semibold transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Employee
        </button>
        <form id="bulkDeleteForm" method="POST" action="{{ route('labours.bulk-destroy') }}" class="hidden" onsubmit="return confirm('Delete selected employees and all their attendance records?')">
            @csrf @method('DELETE')
            <div id="bulkDeleteInputs"></div>
            <button type="submit" id="bulkDeleteBtn" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                Delete Selected (<span id="selectedCount">0</span>)
            </button>
        </form>
        @endif
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-slate-500 text-[11px] font-semibold uppercase tracking-wider border-b border-slate-200 whitespace-nowrap">
                <tr>
                    @if(auth()->user()->isAdmin())
                    <th class="px-4 py-3.5 w-10">
                        <input type="checkbox" id="selectAllLabours" onchange="toggleAllLabours(this)" class="rounded text-blue-600 focus:ring-blue-500">
                    </th>
                    @endif
                    <th class="px-5 py-3.5 w-16">#</th>
                    <th class="px-5 py-3.5">Employee Name</th>
                    <th class="px-5 py-3.5">Project</th>
                    <th class="px-5 py-3.5">Daily Wage</th>
                    <th class="px-5 py-3.5">Weekly Off</th>
                    <th class="px-5 py-3.5">Joining Date</th>
                    <th class="px-5 py-3.5 text-center">Status</th>
                    @if(auth()->user()->isAdmin())
                    <th class="px-5 py-3.5 text-right">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($labours as $idx => $labour)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    @if(auth()->user()->isAdmin())
                    <td class="px-4 py-3.5">
                        <input type="checkbox" value="{{ $labour->id }}" onchange="updateBulkDeleteBtn()" class="labour-chk rounded text-blue-600 focus:ring-blue-500">
                    </td>
                    @endif
                    <td class="px-5 py-3.5 text-slate-400 font-medium">{{ $labours->firstItem() + $idx }}</td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        @php
                            $avatarColors = ['bg-blue-100 text-blue-700', 'bg-indigo-100 text-indigo-700', 'bg-emerald-100 text-emerald-700', 'bg-amber-100 text-amber-700', 'bg-purple-100 text-purple-700'];
                            $ac = $avatarColors[$idx % count($avatarColors)];
                        @endphp
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full {{ $ac }} font-bold text-xs flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($labour->name, 0, 2)) }}
                            </div>
                            <div>
                                <a href="{{ route('labours.show', $labour) }}" class="font-semibold text-slate-900 hover:text-blue-600 transition">{{ $labour->name }}</a>
                                @if($labour->work_type)
                                    <div class="text-xs text-slate-400">{{ $labour->work_type }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        @if($labour->projects->count() > 0)
                            <div class="flex flex-wrap gap-1">
                                @foreach($labour->projects as $proj)
                                    <a href="{{ route('projects.show', $proj) }}" class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 hover:bg-blue-100">{{ $proj->project_name }}</a>
                                @endforeach
                            </div>
                        @else
                            <span class="text-xs text-slate-400">Not assigned</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 font-semibold text-slate-800 whitespace-nowrap">₹{{ number_format($labour->daily_wage, 0) }}</td>
                    <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ $labour->weekly_off_day }}</td>
                    <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">{{ $labour->joining_date->format('d M Y') }}</td>
                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $labour->status === 'active' ? 'text-emerald-600' : 'text-red-500' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $labour->status === 'active' ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                            {{ ucfirst($labour->status) }}
                        </span>
                    </td>
                    @if(auth()->user()->isAdmin())
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-3 text-xs font-medium">
                            <a href="{{ route('labours.show', $labour) }}" class="text-slate-600 hover:text-blue-600 transition">View</a>
                            <button onclick='openEditModal(@json($labour))' class="text-blue-600 hover:text-blue-800 transition">Edit</button>
                            <form method="POST" action="{{ route('labours.destroy', $labour) }}" class="inline" onsubmit="return confirm('Delete {{ $labour->name }} and all their attendance records?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition">Delete</button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="8" class="px-4 py-12 text-center text-slate-400">No employees found. Click <strong>+ Add Employee</strong> to get started.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($labours->hasPages())
    <div class="px-5 py-4 border-t border-slate-200">
        {{ $labours->links() }}
    </div>
    @endif
</div>

@if(auth()->user()->isAdmin())
<!-- Add/Edit Employee Modal -->
<div id="labourModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="px-6 py-4 bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white flex items-center justify-between">
            <h3 id="modalTitle" class="text-base font-bold">Add New Employee</h3>
            <button onclick="closeModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none">&times;</button>
        </div>
        <form id="labourForm" method="POST" action="{{ route('labours.store') }}" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Employee Name *</label>
                    <input type="text" name="name" id="f_name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Phone Number (Optional)</label>
                    <input type="text" name="phone" id="f_phone" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Employee Category</label>
                    <input type="text" name="work_type" id="f_work_type" list="categoryList" placeholder="e.g. Mason, Helper, Electrician" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none">
                    <datalist id="categoryList">
                        <option value="Mason">
                        <option value="Helper">
                        <option value="Electrician">
                        <option value="Carpenter">
                        <option value="Painter">
                        <option value="Plumber">
                        <option value="Welder">
                        <option value="Supervisor">
                    </datalist>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Joining Date *</label>
                    <input type="date" name="joining_date" id="f_joining_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Daily Wage (₹) *</label>
                    <input type="number" step="0.01" name="daily_wage" id="f_daily_wage" value="{{ $defaultWage }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Weekly Off Day *</label>
                    <select name="weekly_off_day" id="f_weekly_off_day" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none">
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                            <option value="{{ $day }}" @selected($day === $defaultWeeklyOff)>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status *</label>
                    <select name="status" id="f_status" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Address</label>
                <textarea name="address" id="f_address" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Additional Details</label>
                <textarea name="details" id="f_details" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-3 border-t border-slate-100">
                <button type="button" onclick="closeModal()" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</button>
                <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 text-sm font-semibold">Save Employee</button>
            </div>
        </form>
    </div>
</div>
<!-- Bulk Add Employees Modal -->
<div id="bulkModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="px-6 py-4 bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white flex items-center justify-between">
            <h3 class="text-base font-bold">Bulk Add Employees</h3>
            <button type="button" onclick="closeBulkModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('labours.bulk-store') }}" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            <div id="bulkRows" class="space-y-2.5">
                <div class="grid grid-cols-12 gap-2 items-center bulk-row">
                    <input type="text" name="rows[0][name]" placeholder="Employee Name *" required class="col-span-5 rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <input type="number" step="0.01" name="rows[0][daily_wage]" placeholder="Wage (₹) *" value="600" required class="col-span-3 rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <input type="text" name="rows[0][work_type]" placeholder="Work Type" class="col-span-3 rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <button type="button" onclick="this.closest('.bulk-row').remove()" class="col-span-1 text-red-500 font-bold text-lg">&times;</button>
                </div>
            </div>
            <button type="button" onclick="addBulkRow()" class="text-xs font-semibold text-blue-600 hover:underline">+ Add Another Row</button>
            <div class="pt-3 flex justify-end gap-3 border-t border-slate-100">
                <button type="button" onclick="closeBulkModal()" class="rounded-full border border-slate-300 px-4 py-2 text-sm">Cancel</button>
                <button type="submit" class="rounded-full bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 text-sm font-semibold">Save All Employees</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('labourModal');
    function openAddModal() {
        document.getElementById('modalTitle').textContent = 'Add New Employee';
        document.getElementById('labourForm').action = "{{ route('labours.store') }}";
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('f_name').value = '';
        document.getElementById('f_phone').value = '';
        document.getElementById('f_work_type').value = '';
        document.getElementById('f_joining_date').value = "{{ date('Y-m-d') }}";
        document.getElementById('f_daily_wage').value = "{{ $defaultWage }}";
        document.getElementById('f_weekly_off_day').value = "{{ $defaultWeeklyOff }}";
        document.getElementById('f_status').value = 'active';
        document.getElementById('f_address').value = '';
        document.getElementById('f_details').value = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditModal(labour) {
        document.getElementById('modalTitle').textContent = 'Edit Employee: ' + labour.name;
        document.getElementById('labourForm').action = `/labours/${labour.id}`;
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('f_name').value = labour.name;
        document.getElementById('f_phone').value = labour.phone || '';
        document.getElementById('f_work_type').value = labour.work_type || '';
        document.getElementById('f_joining_date').value = labour.joining_date ? labour.joining_date.substring(0, 10) : '';
        document.getElementById('f_daily_wage').value = labour.daily_wage;
        document.getElementById('f_weekly_off_day').value = labour.weekly_off_day;
        document.getElementById('f_status').value = labour.status;
        document.getElementById('f_address').value = labour.address || '';
        document.getElementById('f_details').value = labour.details || '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    const bulkModal = document.getElementById('bulkModal');
    let bulkIdx = 1;
    function openBulkModal() { bulkModal.classList.remove('hidden'); bulkModal.classList.add('flex'); }
    function closeBulkModal() { bulkModal.classList.add('hidden'); bulkModal.classList.remove('flex'); }
    function addBulkRow() {
        const wrap = document.getElementById('bulkRows');
        const div = document.createElement('div');
        div.className = 'grid grid-cols-12 gap-2 items-center bulk-row';
        div.innerHTML = `
            <input type="text" name="rows[${bulkIdx}][name]" placeholder="Employee Name *" required class="col-span-5 rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="number" step="0.01" name="rows[${bulkIdx}][daily_wage]" placeholder="Wage (₹) *" value="600" required class="col-span-3 rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="text" name="rows[${bulkIdx}][work_type]" placeholder="Work Type" class="col-span-3 rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <button type="button" onclick="this.closest('.bulk-row').remove()" class="col-span-1 text-red-500 font-bold text-lg">&times;</button>
        `;
        wrap.appendChild(div);
        bulkIdx++;
    }

    function toggleAllLabours(master) {
        document.querySelectorAll('.labour-chk').forEach(chk => {
            chk.checked = master.checked;
        });
        updateBulkDeleteBtn();
    }

    function updateBulkDeleteBtn() {
        const checked = Array.from(document.querySelectorAll('.labour-chk:checked'));
        const form = document.getElementById('bulkDeleteForm');
        const inputs = document.getElementById('bulkDeleteInputs');
        const countEl = document.getElementById('selectedCount');
        if (!form || !inputs || !countEl) return;

        inputs.innerHTML = '';
        checked.forEach(chk => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'labour_ids[]';
            input.value = chk.value;
            inputs.appendChild(input);
        });

        countEl.textContent = checked.length;
        form.classList.toggle('hidden', checked.length === 0);
    }
</script>
@endpush
