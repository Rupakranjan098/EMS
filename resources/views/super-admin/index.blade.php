@extends('layouts.app')

@section('title', 'Super Admin')
@section('page_title', 'SaaS Super Admin Panel')

@section('content')
<div class="rounded-3xl bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white p-6 shadow-xl mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">SaaS Super Admin</h2>
        <p class="text-xs sm:text-sm text-blue-100/80 mt-1">Manage registered companies, subscription plans, and expiry dates.</p>
    </div>
    <button onclick="openAddTenantModal()" class="px-5 py-2.5 rounded-full bg-white text-slate-900 text-xs font-bold shadow-sm hover:bg-blue-50 transition self-start sm:self-auto">
        + Add Company
    </button>
</div>

<!-- Top 3 Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500">Total Companies</div>
        <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalTenants }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-emerald-600">Active Tenants</div>
        <div class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $activeTenants }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-blue-600">Total Platform Users</div>
        <div class="text-3xl font-extrabold text-blue-600 mt-2">{{ $totalUsers }}</div>
    </div>
</div>

<!-- Full-Width Clean Tenants Table -->
<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-bold text-slate-900">Registered Companies</h2>
        <span class="text-xs text-slate-400">{{ $tenants->count() }} total</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-slate-500 text-[11px] font-semibold uppercase tracking-wider border-b border-slate-200 whitespace-nowrap">
                <tr>
                    <th class="px-6 py-3.5">Company Name</th>
                    <th class="px-6 py-3.5">Plan</th>
                    <th class="px-6 py-3.5 text-center">Admins</th>
                    <th class="px-6 py-3.5">Validity</th>
                    <th class="px-6 py-3.5 text-center">Status</th>
                    <th class="px-6 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($tenants as $t)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-semibold text-slate-900">{{ $t->name }}</div>
                        <div class="text-xs text-slate-400">{{ $t->slug }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 uppercase">{{ $t->plan }}</span>
                    </td>
                    <td class="px-6 py-4 text-center font-semibold text-slate-700">{{ $t->users_count }}</td>
                    <td class="px-6 py-4 text-xs text-slate-600 whitespace-nowrap">
                        {{ $t->starts_at ? $t->starts_at->format('d M Y') : '-' }}
                        &ndash;
                        {{ $t->expires_at ? $t->expires_at->format('d M Y') : 'Lifetime' }}
                    </td>
                    <td class="px-6 py-4 text-center whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $t->status === 'active' ? 'text-emerald-600' : 'text-red-500' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $t->status === 'active' ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                            {{ ucfirst($t->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right whitespace-nowrap space-x-3 text-xs font-semibold">
                        <button type="button" onclick='openEditTenantModal(@json($t))' class="text-blue-600 hover:text-blue-800">Edit</button>
                        <form method="POST" action="{{ route('super-admin.tenants.toggle', $t) }}" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="{{ $t->status === 'active' ? 'text-red-500 hover:text-red-700' : 'text-emerald-600 hover:text-emerald-800' }}">
                                {{ $t->status === 'active' ? 'Suspend' : 'Activate' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add Company Modal -->
<div id="addTenantModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white flex items-center justify-between">
            <h3 class="text-base font-bold">Add New Company</h3>
            <button type="button" onclick="closeAddTenantModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('super-admin.tenants.store') }}" class="p-6 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Company Name *</label>
                <input type="text" name="company_name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Plan</label>
                <select name="plan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="free">Free (Max 5 Employees)</option>
                    <option value="basic">Basic (Max 20 Employees)</option>
                    <option value="pro" selected>Pro (Unlimited Employees)</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Start Date</label>
                    <input type="date" name="starts_at" value="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">End Date</label>
                    <input type="date" name="expires_at" value="{{ now()->addYear()->toDateString() }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Admin Name *</label>
                <input type="text" name="admin_name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Admin Email *</label>
                <input type="email" name="admin_email" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Admin Password *</label>
                <input type="password" name="admin_password" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeAddTenantModal()" class="rounded-full border border-slate-300 px-4 py-2 text-sm">Cancel</button>
                <button type="submit" class="rounded-full bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 text-sm font-semibold">Create Company</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Tenant Modal -->
<div id="editTenantModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white flex items-center justify-between">
            <h3 class="text-base font-bold">Edit Company</h3>
            <button type="button" onclick="closeEditTenantModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none">&times;</button>
        </div>
        <form id="editTenantForm" method="POST" class="p-6 space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Company Name *</label>
                <input type="text" name="company_name" id="et_name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Plan</label>
                <select name="plan" id="et_plan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="free">Free (Max 5 Employees)</option>
                    <option value="basic">Basic (Max 20 Employees)</option>
                    <option value="pro">Pro (Unlimited Employees)</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Start Date</label>
                    <input type="date" name="starts_at" id="et_start" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">End Date</label>
                    <input type="date" name="expires_at" id="et_end" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeEditTenantModal()" class="rounded-full border border-slate-300 px-4 py-2 text-sm">Cancel</button>
                <button type="submit" class="rounded-full bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 text-sm font-semibold">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const addModal = document.getElementById('addTenantModal');
    function openAddTenantModal() { addModal.classList.remove('hidden'); addModal.classList.add('flex'); }
    function closeAddTenantModal() { addModal.classList.add('hidden'); addModal.classList.remove('flex'); }

    const etModal = document.getElementById('editTenantModal');
    function openEditTenantModal(t) {
        document.getElementById('editTenantForm').action = `/super-admin/tenants/${t.id}`;
        document.getElementById('et_name').value = t.name;
        document.getElementById('et_plan').value = ['free', 'basic', 'pro'].includes(t.plan) ? t.plan : 'pro';
        document.getElementById('et_start').value = t.starts_at ? t.starts_at.substring(0, 10) : '';
        document.getElementById('et_end').value = t.expires_at ? t.expires_at.substring(0, 10) : '';
        etModal.classList.remove('hidden');
        etModal.classList.add('flex');
    }
    function closeEditTenantModal() {
        etModal.classList.add('hidden');
        etModal.classList.remove('flex');
    }
</script>
@endpush
