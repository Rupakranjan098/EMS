<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ \App\Models\Setting::getValue('company_name', 'Labour Management System') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#0B1739">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.3s ease-out both; }
        /* Flatpickr Deep Navy & Blue Theme */
        .flatpickr-calendar { border-radius: 16px !important; border: 1px solid #e2e8f0 !important; box-shadow: 0 20px 25px -5px rgba(11, 23, 57, 0.15) !important; overflow: hidden; font-family: 'Inter', sans-serif !important; }
        .flatpickr-months { background: linear-gradient(90deg, #0B1739, #102454) !important; padding: 8px 4px !important; }
        .flatpickr-months .flatpickr-month, .flatpickr-current-month .flatpickr-monthDropdown-months, .flatpickr-current-month input.cur-year { color: #ffffff !important; fill: #ffffff !important; font-weight: 700 !important; }
        .flatpickr-months .flatpickr-prev-month, .flatpickr-months .flatpickr-next-month { color: #ffffff !important; fill: #ffffff !important; top: 8px !important; }
        .flatpickr-weekdays { background: #f8fafc !important; border-bottom: 1px solid #e2e8f0 !important; }
        span.flatpickr-weekday { color: #475569 !important; font-weight: 600 !important; font-size: 11px !important; }
        .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #2563eb !important; border-color: #2563eb !important; color: #ffffff !important; font-weight: 700 !important; }
        .flatpickr-day.today { border-color: #2563eb !important; color: #2563eb !important; font-weight: 700 !important; }
        .flatpickr-day:hover { background: #eff6ff !important; border-color: #bfdbfe !important; }
        @media print {
            .no-print { display: none !important; }
            .print-full { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen flex">
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden no-print"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-gradient-to-b from-[#0A1633] via-[#0D1E47] to-[#09132C] text-white lg:my-3 lg:ml-3 lg:rounded-3xl shadow-xl flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 no-print">
        <div class="pt-6 pb-5 px-5 flex items-center gap-3 border-b border-white/10">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white font-extrabold text-sm flex items-center justify-center shadow-lg shadow-blue-600/30 shrink-0">
                EMS
            </div>
            <div class="min-w-0">
                <div class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</div>
                <div class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ auth()->user()->role?->display_name ?? 'Online' }}
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-5 space-y-2 overflow-y-auto text-sm">
            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('super-admin.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('super-admin.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-600/30' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Super Admin
            </a>
            @else
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-600/30' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <a href="{{ route('labours.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('labours.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-600/30' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Employee
            </a>

            <a href="{{ route('projects.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('projects.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-600/30' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Projects
            </a>

            <a href="{{ route('project-attendance.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('project-attendance.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-600/30' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                Attendance
            </a>

            <a href="{{ route('project-reports.weekly') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('project-reports.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-600/30' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Weekly Reports
            </a>

            <a href="{{ route('subscription.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('subscription.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-600/30' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Subscription
            </a>
            @endif
        </nav>

        <div class="p-4 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold text-red-300 bg-red-500/10 border border-red-500/20 hover:bg-red-500/20 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 print-full">
        <!-- Top Floating Pill Header -->
        <header class="mx-4 mt-3 rounded-full bg-white/95 backdrop-blur-md border border-slate-200 shadow-sm px-4 sm:px-6 py-2.5 flex items-center justify-between sticky top-3 z-20 no-print">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-full text-slate-600 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight px-2">@yield('page_title', 'Dashboard')</h1>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2.5">
                <a href="{{ route('profile.index') }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-50 border border-slate-200 text-xs font-medium text-slate-700 hover:border-blue-400 transition">
                    <span class="w-5 h-5 rounded-full bg-blue-600 text-white font-bold text-[10px] flex items-center justify-center">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                    <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                </a>
                @if(!auth()->user()->isSuperAdmin())
                <a href="{{ route('project-attendance.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold tracking-wide shadow-sm transition">
                    Mark Attendance &rarr;
                </a>
                @endif
            </div>
        </header>

        <!-- Skeleton Loader -->
        <div id="page-skeleton" class="p-4 sm:p-6 space-y-5 animate-pulse no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="h-28 rounded-2xl bg-white border border-slate-200 p-4 space-y-3"><div class="h-4 w-24 bg-blue-100 rounded"></div><div class="h-7 w-16 bg-slate-200 rounded"></div></div>
                <div class="h-28 rounded-2xl bg-white border border-slate-200 p-4 space-y-3"><div class="h-4 w-24 bg-blue-100 rounded"></div><div class="h-7 w-16 bg-slate-200 rounded"></div></div>
                <div class="h-28 rounded-2xl bg-white border border-slate-200 p-4 space-y-3"><div class="h-4 w-24 bg-blue-100 rounded"></div><div class="h-7 w-16 bg-slate-200 rounded"></div></div>
                <div class="h-28 rounded-2xl bg-white border border-slate-200 p-4 space-y-3"><div class="h-4 w-24 bg-blue-100 rounded"></div><div class="h-7 w-16 bg-slate-200 rounded"></div></div>
            </div>
            <div class="h-72 rounded-2xl bg-white border border-slate-200 p-5 space-y-4">
                <div class="h-5 w-40 bg-slate-200 rounded"></div>
                <div class="h-10 w-full bg-slate-100 rounded-xl"></div>
                <div class="h-10 w-full bg-slate-100 rounded-xl"></div>
                <div class="h-10 w-full bg-slate-100 rounded-xl"></div>
            </div>
        </div>

        <!-- Page Body -->
        <main id="page-content" class="hidden flex-1 p-4 sm:p-6 overflow-x-hidden animate-fade-in">
            @if(session('success'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between no-print">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 no-print">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 no-print">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<!-- Toast Container -->
<div id="toast-container" class="fixed bottom-5 right-5 z-50 space-y-2 no-print"></div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const colors = {
            success: 'bg-emerald-600 text-white',
            error: 'bg-red-600 text-white',
            info: 'bg-blue-600 text-white'
        };
        const toast = document.createElement('div');
        toast.className = `px-4 py-3 rounded-xl shadow-lg text-sm font-medium transition-opacity duration-300 ${colors[type] || colors.info}`;
        toast.textContent = message;
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const sk = document.getElementById('page-skeleton');
        const pc = document.getElementById('page-content');
        if (sk && pc) {
            setTimeout(() => {
                sk.classList.add('hidden');
                pc.classList.remove('hidden');
            }, 180);
        }
        if (window.flatpickr) {
            flatpickr('input[type="date"]', {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd M Y',
                allowInput: true
            });
        }
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        }
    });
</script>
@stack('scripts')
</body>
</html>
