<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Employee Management System - Track employee attendance, manage projects, and generate weekly payment reports.">
    <meta name="keywords" content="employee management system, attendance tracking, project attendance, weekly payment report">
    <meta name="robots" content="index, follow">
    <title>@yield('title', 'Sign In') - Employee Management System</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#0B1739">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-float { animation: floatSlow 4s ease-in-out infinite; }
        .animate-fade-up { animation: fadeUp 0.6s ease-out both; }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
            -webkit-text-fill-color: #0f172a !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-slate-50 to-blue-100 flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl shadow-blue-900/10 overflow-hidden border border-slate-200/80 animate-fade-up">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            <!-- Left Panel -->
            <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-[#0B1739] via-[#102454] to-[#0A193D] text-white p-10 relative overflow-hidden">
                <div class="absolute -top-12 -right-12 w-40 h-40 bg-blue-500/20 rounded-full blur-2xl animate-pulse pointer-events-none"></div>
                <div class="absolute -bottom-12 -left-12 w-44 h-44 bg-indigo-500/20 rounded-full blur-2xl animate-pulse pointer-events-none"></div>
                <div>
                    <h1 class="text-3xl font-extrabold text-white leading-tight">
                        Employee<br>
                        <span class="text-blue-400">Management</span> System
                    </h1>
                    <p class="text-sm text-blue-100/80 mt-3 max-w-xs leading-relaxed">
                        Manage your team, track attendance, and build a productive workplace.
                    </p>
                </div>

                <!-- Clean Workplace Illustration -->
                <div class="my-6 flex items-center justify-center animate-float">
                    <svg class="w-72 h-52" viewBox="0 0 360 240" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="30" y="25" width="300" height="175" rx="20" fill="#EFF6FF"/>
                        <rect x="115" y="40" width="130" height="105" rx="14" fill="#FFFFFF" stroke="#BFDBFE" stroke-width="2"/>
                        <circle cx="150" cy="70" r="14" fill="#2563EB" fill-opacity="0.15"/>
                        <circle cx="150" cy="67" r="6" fill="#2563EB"/>
                        <path d="M140 80c0-5 20-5 20 0" fill="#2563EB"/>
                        <rect x="174" y="62" width="54" height="7" rx="3.5" fill="#CBD5E1"/>
                        <rect x="174" y="75" width="38" height="6" rx="3" fill="#E2E8F0"/>
                        <circle cx="145" cy="105" r="7" fill="#3B82F6"/>
                        <path d="M142 105l2 2 4-4" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="160" y="102" width="66" height="6" rx="3" fill="#CBD5E1"/>
                        <circle cx="145" cy="124" r="7" fill="#3B82F6"/>
                        <path d="M142 124l2 2 4-4" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="160" y="121" width="52" height="6" rx="3" fill="#E2E8F0"/>
                        <rect x="55" y="168" width="250" height="10" rx="5" fill="#CBD5E1"/>
                        <rect x="145" y="138" width="70" height="32" rx="6" fill="#1E40AF"/>
                        <rect x="150" y="142" width="60" height="22" rx="3" fill="#DBEAFE"/>
                    </svg>
                </div>

                <!-- 4 Feature Badges -->
                <div class="grid grid-cols-4 gap-3 text-center">
                    <div class="flex flex-col items-center group cursor-default">
                        <div class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-blue-600 mb-1.5 transition-transform duration-200 group-hover:-translate-y-1 group-hover:shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-[11px] font-semibold text-blue-100 leading-tight">Manage<br>Employees</span>
                    </div>
                    <div class="flex flex-col items-center group cursor-default">
                        <div class="w-10 h-10 rounded-full bg-white/10 border border-white/20 shadow-sm flex items-center justify-center text-blue-300 mb-1.5 transition-transform duration-200 group-hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <span class="text-[11px] font-semibold text-blue-100 leading-tight">Track<br>Performance</span>
                    </div>
                    <div class="flex flex-col items-center group cursor-default">
                        <div class="w-10 h-10 rounded-full bg-white/10 border border-white/20 shadow-sm flex items-center justify-center text-blue-300 mb-1.5 transition-transform duration-200 group-hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="text-[11px] font-semibold text-blue-100 leading-tight">Manage<br>Attendance</span>
                    </div>
                    <div class="flex flex-col items-center group cursor-default">
                        <div class="w-10 h-10 rounded-full bg-white/10 border border-white/20 shadow-sm flex items-center justify-center text-blue-300 mb-1.5 transition-transform duration-200 group-hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-[11px] font-semibold text-blue-100 leading-tight">Secure &amp;<br>Reliable</span>
                    </div>
                </div>
            </div>

            <!-- Right Panel -->
            <div class="p-8 sm:p-12 flex flex-col justify-center">
                <div class="w-full max-w-sm mx-auto">
                    @yield('content')
                </div>
            </div>
        </div>

        <div class="bg-slate-50/70 border-t border-slate-100 py-3 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} Employee Management System. All rights reserved.
        </div>
    </div>
</body>
</html>
