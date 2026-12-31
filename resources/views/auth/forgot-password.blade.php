@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
<h2 class="text-xl font-semibold text-slate-900 mb-1">Forgot Password</h2>
<p class="text-sm text-slate-500 mb-6">Enter your email address to receive reset instructions</p>

@if (session('status'))
    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-sm text-emerald-700">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-sm text-red-700">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" class="space-y-4">
    @csrf
    <div>
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
               placeholder="admin@ams.local"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
    </div>

    <button type="submit"
            class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 text-sm transition shadow-sm">
        Send Reset Link
    </button>
</form>

<div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">&larr; Back to Sign In</a>
</div>
@endsection
