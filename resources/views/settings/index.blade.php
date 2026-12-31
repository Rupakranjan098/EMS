@extends('layouts.app')

@section('title', 'Settings')
@section('page_title', 'System Settings')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Company & Attendance Settings -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Company &amp; Attendance Configuration</h2>
        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Company Name</label>
                <input type="text" name="company_name" value="{{ $settings['company_name'] }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Company Logo</label>
                <input type="file" name="company_logo" accept="image/*" class="w-full text-sm text-slate-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Default Weekly Off</label>
                    <select name="default_weekly_off" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                            <option value="{{ $day }}" @selected($settings['default_weekly_off'] === $day)>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Default Daily Wage (₹)</label>
                    <input type="number" step="0.01" name="default_daily_wage" value="{{ $settings['default_daily_wage'] }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100">
                <h3 class="text-xs font-semibold text-slate-500 uppercase mb-3">Attendance Symbol Labels</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div><label class="text-xs text-slate-500">P</label><input type="text" name="symbol_P" value="{{ $settings['symbol_P'] }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm"></div>
                    <div><label class="text-xs text-slate-500">A</label><input type="text" name="symbol_A" value="{{ $settings['symbol_A'] }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm"></div>
                    <div><label class="text-xs text-slate-500">W</label><input type="text" name="symbol_W" value="{{ $settings['symbol_W'] }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm"></div>
                    <div><label class="text-xs text-slate-500">H</label><input type="text" name="symbol_H" value="{{ $settings['symbol_H'] }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm"></div>
                    <div><label class="text-xs text-slate-500">L</label><input type="text" name="symbol_L" value="{{ $settings['symbol_L'] }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm"></div>
                </div>
            </div>

            <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 text-sm font-semibold">Save Settings</button>
        </form>
    </div>

    <!-- User & Role Management -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900 mb-4">Add New User</h2>
            <form method="POST" action="{{ route('settings.users.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @csrf
                <input type="text" name="name" placeholder="Full Name *" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <input type="text" name="username" placeholder="Username" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <input type="email" name="email" placeholder="Email *" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <input type="text" name="phone" placeholder="Phone" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <select name="role_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                    @endforeach
                </select>
                <input type="password" name="password" placeholder="Password (min 6) *" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <div class="sm:col-span-2">
                    <button type="submit" class="rounded-xl bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 text-sm font-semibold">Create User</button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-200"><h3 class="text-sm font-semibold text-slate-900">System Users</h3></div>
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr><th class="px-4 py-2.5">Name</th><th class="px-4 py-2.5">Role</th><th class="px-4 py-2.5">Status</th><th class="px-4 py-2.5 text-right">Action</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                    <tr>
                        <td class="px-4 py-2.5"><div class="font-medium">{{ $u->name }}</div><div class="text-xs text-slate-400">{{ $u->email }}</div></td>
                        <td class="px-4 py-2.5 text-xs">{{ $u->role?->display_name ?? 'User' }}</td>
                        <td class="px-4 py-2.5"><span class="px-2 py-0.5 rounded-full text-xs {{ $u->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="px-4 py-2.5 text-right">
                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('settings.users.toggle', $u) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-xs font-medium text-blue-600 hover:underline">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
