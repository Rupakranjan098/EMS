@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="text-center mb-6">
    <h2 class="text-2xl font-bold text-white">Welcome Back</h2>
    <p class="text-sm text-stone-400 mt-1">Sign in to your Employee Management System</p>
</div>

@if ($errors->any())
    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-sm text-red-700">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login.post') }}" class="space-y-4">
    @csrf
    <div class="relative">
        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </span>
        <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
               placeholder="Email or Username"
               class="w-full rounded-xl border border-[#3a3326] bg-[#141311] text-white placeholder-stone-500 pl-11 pr-4 py-3 text-sm focus:border-[#b59862] focus:ring-2 focus:ring-[#b59862]/20 outline-none">
    </div>

    <div class="relative">
        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </span>
        <input id="password" name="password" type="password" required
               placeholder="Password"
               class="w-full rounded-xl border border-[#3a3326] bg-[#141311] text-white placeholder-stone-500 pl-11 pr-11 py-3 text-sm focus:border-[#b59862] focus:ring-2 focus:ring-[#b59862]/20 outline-none">
        <button type="button" onclick="const p=document.getElementById('password'); p.type=p.type==='password'?'text':'password'"
                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        </button>
    </div>

    <div class="flex items-center justify-between text-xs">
        <label class="inline-flex items-center text-slate-600">
            <input name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 mr-2">
            Remember Me
        </label>
        <a href="{{ route('password.request') }}" class="font-medium text-blue-600 hover:text-blue-700">Forgot Password?</a>
    </div>

    <button type="submit"
            class="w-full rounded-xl bg-[#b59862] hover:bg-[#9e8352] text-white font-semibold py-3 text-sm transition shadow-md shadow-[#b59862]/20 flex items-center justify-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
        Login
    </button>
</form>

<div class="mt-6 text-center text-sm text-slate-600">
    Don't have an account?
    <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Sign Up</a>
</div>
@endsection
