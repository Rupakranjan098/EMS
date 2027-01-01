@extends('layouts.app')

@section('title', 'My Profile')
@section('page_title', 'My Profile')

@section('content')
<!-- Deep Navy Hero Banner -->
<div class="rounded-3xl bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white p-6 shadow-xl mb-6 flex flex-col sm:flex-row sm:items-center gap-4">
    <div class="w-16 h-16 rounded-full bg-blue-600 ring-4 ring-white/20 text-white font-bold text-xl flex items-center justify-center shadow-lg shrink-0">
        {{ strtoupper(substr($user->name, 0, 2)) }}
    </div>
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">{{ $user->name }}</h2>
        <p class="text-xs sm:text-sm text-blue-100/80 mt-0.5">{{ $user->email }} &bull; {{ $user->role?->display_name ?? 'User' }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Profile Info -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-base font-bold text-slate-900 mb-4">Profile Information</h3>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Email Address *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <button type="submit" class="rounded-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 text-sm font-semibold shadow-sm transition">Save Profile</button>
        </form>
    </div>

    <!-- Change Password -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-base font-bold text-slate-900 mb-4">Change Password</h3>
        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Current Password *</label>
                <input type="password" name="current_password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">New Password (min 6) *</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Confirm New Password *</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <button type="submit" class="rounded-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 text-sm font-semibold shadow-sm transition">Update Password</button>
        </form>
    </div>
</div>
@endsection
