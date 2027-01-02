@extends('layouts.guest')

@section('title', 'Sign Up')

@section('content')
<div class="text-center mb-6">
    <h2 class="text-2xl font-bold text-slate-900">Create Account</h2>
    <p class="text-sm text-slate-500 mt-1">Sign up for Employee Management System</p>
</div>

@if ($errors->any())
    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-sm text-red-700">
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register.post') }}" class="space-y-3.5">
    @csrf
    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
           placeholder="Full Name"
           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">

    <input id="email" name="email" type="email" value="{{ old('email') }}" required
           placeholder="Email Address"
           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">

    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required
           placeholder="Phone Number"
           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">

    <div class="relative">
        <input id="password" name="password" type="password" required
               placeholder="Password (min 6 characters)"
               class="w-full rounded-xl border border-slate-300 pl-4 pr-11 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
        <button type="button" onclick="const p=document.getElementById('password'); p.type=p.type==='password'?'text':'password'"
                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        </button>
    </div>

    <div class="relative">
        <input id="password_confirmation" name="password_confirmation" type="password" required
               placeholder="Confirm Password"
               class="w-full rounded-xl border border-slate-300 pl-4 pr-11 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
        <button type="button" onclick="const p=document.getElementById('password_confirmation'); p.type=p.type==='password'?'text':'password'"
                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        </button>
    </div>

    <button type="submit"
            class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 text-sm transition shadow-md shadow-blue-600/20">
        Sign Up
    </button>
</form>

<div class="mt-6 text-center text-sm text-slate-600">
    Already have an account?
    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Login</a>
</div>
@endsection
