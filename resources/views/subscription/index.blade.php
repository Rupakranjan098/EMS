@extends('layouts.app')

@section('title', 'Subscription')
@section('page_title', 'Subscription & Plans')

@section('content')
<div class="rounded-3xl bg-gradient-to-r from-[#0B1739] via-[#102454] to-[#0A193D] text-white p-6 shadow-xl mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Subscription &amp; Plans</h2>
        <p class="text-xs sm:text-sm text-blue-100/80 mt-1">
            Current Plan: <strong class="uppercase text-white">{{ $tenant?->plan ?? 'Pro' }}</strong>
            &bull; Employees Used: <strong>{{ $employeeCount }} / {{ ($tenant?->plan === 'free' ? 5 : ($tenant?->plan === 'basic' ? 20 : 'Unlimited')) }}</strong>
            @if($tenant?->expires_at)
                &bull; Expires: <strong>{{ $tenant->expires_at->format('d M Y') }}</strong>
            @endif
        </p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Free Plan -->
    <div class="bg-white rounded-3xl border {{ ($tenant?->plan === 'free') ? 'border-blue-600 ring-2 ring-blue-600/20' : 'border-slate-200' }} p-6 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-bold text-slate-900">Free</span>
                @if($tenant?->plan === 'free')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">Current Plan</span>
                @endif
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-3">₹0 <span class="text-xs font-normal text-slate-400">/ month</span></div>
            <ul class="mt-5 space-y-2.5 text-sm text-slate-600">
                <li>&#10003; Up to <strong>5 Employees</strong></li>
                <li>&#10003; Project-wise Attendance</li>
                <li>&#10003; Weekly PDF Reports</li>
            </ul>
        </div>
        <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-400">Contact Super Admin to switch plan.</div>
    </div>

    <!-- Basic Plan -->
    <div class="bg-white rounded-3xl border {{ ($tenant?->plan === 'basic') ? 'border-blue-600 ring-2 ring-blue-600/20' : 'border-slate-200' }} p-6 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-bold text-slate-900">Basic</span>
                @if($tenant?->plan === 'basic')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">Current Plan</span>
                @endif
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-3">₹149 <span class="text-xs font-normal text-slate-400">/ month</span></div>
            <ul class="mt-5 space-y-2.5 text-sm text-slate-600">
                <li>&#10003; Up to <strong>20 Employees</strong></li>
                <li>&#10003; Unlimited Projects</li>
                <li>&#10003; Weekly Payment &amp; PDF/Excel</li>
            </ul>
        </div>
        <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-400">Contact Super Admin to upgrade.</div>
    </div>

    <!-- Pro Plan -->
    <div class="bg-gradient-to-b from-[#0B1739] to-[#102454] text-white rounded-3xl border {{ ($tenant?->plan === 'pro' || $tenant?->plan === 'enterprise') ? 'ring-2 ring-blue-400' : 'border-slate-800' }} p-6 shadow-xl flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-bold">Pro</span>
                @if($tenant?->plan === 'pro' || $tenant?->plan === 'enterprise')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-white/15 text-white">Current Plan</span>
                @endif
            </div>
            <div class="text-3xl font-extrabold mt-3">₹199 <span class="text-xs font-normal text-blue-200">/ month</span></div>
            <ul class="mt-5 space-y-2.5 text-sm text-blue-100">
                <li>&#10003; <strong>Unlimited Employees</strong></li>
                <li>&#10003; Unlimited Projects</li>
                <li>&#10003; Priority Support &amp; Exports</li>
            </ul>
        </div>
        <div class="mt-6 pt-4 border-t border-white/10 text-xs text-blue-200">Contact Super Admin to upgrade.</div>
    </div>
</div>
@endsection
