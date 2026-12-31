@extends('layouts.guest')

@section('title', 'Sign Up')

@section('content')
<div class="text-center mb-6">
    <h2 class="text-2xl font-bold text-white">Create Account</h2>
    <p class="text-sm text-stone-400 mt-1">Sign up for Employee Management System</p>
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
           class="w-full rounded-xl border border-[#3a3326] bg-[#141311] text-white placeholder-stone-500 px-4 py-2.5 text-sm focus:border-[#b59862] focus:ring-2 focus:ring-[#b59862]/20 outline-none">

    <input id="email" name="email" type="email" value="{{ old('email') }}" required
           placeholder="Email Address"
           class="w-full rounded-xl border border-[#3a3326] bg-[#141311] text-white placeholder-stone-500 px-4 py-2.5 text-sm focus:border-[#b59862] focus:ring-2 focus:ring-[#b59862]/20 outline-none">

    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required
           placeholder="Phone Number"
           class="w-full rounded-xl border border-[#3a3326] bg-[#141311] text-white placeholder-stone-500 px-4 py-2.5 text-sm focus:border-[#b59862] focus:ring-2 focus:ring-[#b59862]/20 outline-none">

    <input id="password" name="password" type="password" required
           placeholder="Password (min 6 characters)"
           class="w-full rounded-xl border border-[#3a3326] bg-[#141311] text-white placeholder-stone-500 px-4 py-2.5 text-sm focus:border-[#b59862] focus:ring-2 focus:ring-[#b59862]/20 outline-none">

    <input id="password_confirmation" name="password_confirmation" type="password" required
           placeholder="Confirm Password"
           class="w-full rounded-xl border border-[#3a3326] bg-[#141311] text-white placeholder-stone-500 px-4 py-2.5 text-sm focus:border-[#b59862] focus:ring-2 focus:ring-[#b59862]/20 outline-none">

    <button type="submit"
            class="w-full rounded-xl bg-[#b59862] hover:bg-[#9e8352] text-white font-semibold py-3 text-sm transition shadow-md shadow-[#b59862]/20">
        Sign Up
    </button>
</form>

<div class="mt-6 text-center text-sm text-slate-600">
    Already have an account?
    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Login</a>
</div>
@endsection
