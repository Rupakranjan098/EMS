<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ \App\Models\Setting::getValue('company_name', 'Labour Management System') }}</title>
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
        /* Dark Mode (toggled via body.dark-mode) */
        body.dark-mode { background-color: #090d16 !important; color: #e2e8f0 !important; }
        body.dark-mode header { background-color: rgba(20, 19, 17, 0.92) !important; border-color: #2b261d !important; }
        body.dark-mode header h1, body.dark-mode header .text-slate-900 { color: #ffffff !important; }
        body.dark-mode main .bg-white { background-color: #191815 !important; border-color: #2b261d !important; color: #e7e5e4 !important; }
        body.dark-mode main .bg-slate-50, body.dark-mode main .bg-slate-50\/80, body.dark-mode main .bg-slate-50\/70, body.dark-mode main .bg-slate-100 { background-color: #211f1b !important; }
        body.dark-mode main .text-slate-900, body.dark-mode main .text-slate-800 { color: #fafaf9 !important; }
        body.dark-mode main .text-slate-700, body.dark-mode main .text-slate-600 { color: #d6d3d1 !important; }
        body.dark-mode main .text-slate-500, body.dark-mode main .text-slate-400 { color: #a8a29e !important; }
        body.dark-mode main .border-slate-200, body.dark-mode main .border-slate-200\/80, body.dark-mode main .border-slate-200\/90, body.dark-mode main .border-slate-100, body.dark-mode main .border-slate-300 { border-color: #2b261d !important; }
        body.dark-mode main .divide-slate-100 > :not([hidden]) ~ :not([hidden]), body.dark-mode main .divide-slate-200 > :not([hidden]) ~ :not([hidden]) { border-color: #2b261d !important; }
        body.dark-mode main input, body.dark-mode main select, body.dark-mode main textarea { background-color: #141311 !important; color: #fafaf9 !important; border-color: #3a3326 !important; }
        body.dark-mode main .bg-blue-600 { background-color: #b59862 !important; color: #ffffff !important; }
        body.dark-mode main .bg-blue-600:hover { background-color: #9e8352 !important; }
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
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-[#141311] text-white border border-[#2b261d] lg:my-3 lg:ml-3 lg:rounded-3xl shadow-2xl flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 no-print">
        <div class="pt-7 pb-5 px-5 flex flex-col items-center text-center border-b border-white/10">
            <div class="w-20 h-20 rounded-full p-1 bg-white ring-4 ring-[#b59862]/50 shadow-lg mb-3 overflow-hidden flex items-center justify-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div class="text-base font-bold text-white truncate max-w-full">{{ auth()->user()->name }}</div>
            <div class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-400 mt-1">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                {{ auth()->user()->role?->display_name ?? 'Online' }}
            </div>
        </div>

        <nav class="flex-1 px-4 py-5 space-y-2 overflow-y-auto text-sm">
            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('super-admin.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('super-admin.*') ? 'bg-[#b59862] text-white shadow-lg shadow-[#b59862]/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Super Admin
            </a>
            @else
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('dashboard') ? 'bg-[#b59862] text-white shadow-lg shadow-[#b59862]/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <a href="{{ route('labours.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('labours.*') ? 'bg-[#b59862] text-white shadow-lg shadow-[#b59862]/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Employee
            </a>

            <a href="{{ route('projects.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('projects.*') ? 'bg-[#b59862] text-white shadow-lg shadow-[#b59862]/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Projects
            </a>

            <a href="{{ route('project-attendance.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('project-attendance.*') ? 'bg-[#b59862] text-white shadow-lg shadow-[#b59862]/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                Attendance
            </a>

            <a href="{{ route('project-reports.weekly') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full font-medium transition {{ request()->routeIs('project-reports.*') ? 'bg-[#b59862] text-white shadow-lg shadow-[#b59862]/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Weekly Reports
            </a>
            @endif
        </nav>

        <div class="p-4 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold text-amber-400 bg-[#211e18] border border-[#3a3326] hover:bg-[#2c271f] transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 print-full">
        <!-- Top Floating Pill Header -->
        <header class="mx-4 mt-3 rounded-full bg-[#141311]/95 backdrop-blur-md border border-[#3a3326] shadow-xl px-4 sm:px-6 py-2.5 flex items-center justify-between sticky top-3 z-20 no-print">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-full text-stone-300 hover:bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="hidden sm:flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#d4af7a] to-[#b59862] p-0.5 flex items-center justify-center shadow-sm">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full rounded-full object-contain bg-white">
                    </div>
                    <div>
                        <div class="text-xs font-extrabold text-white tracking-wider uppercase leading-none">EMS</div>
                        <div class="text-[9px] text-[#d4af7a] tracking-widest uppercase mt-0.5">Attendance</div>
                    </div>
                </div>
            </div>

            <!-- Center Quick Nav -->
            @if(!auth()->user()->isSuperAdmin())
            <nav class="hidden xl:flex items-center gap-5 text-xs font-medium">
                <a href="{{ route('dashboard') }}" class="py-1 transition {{ request()->routeIs('dashboard') ? 'text-[#e2b879] border-b-2 border-[#e2b879] font-semibold' : 'text-stone-300 hover:text-white' }}">Dashboard</a>
                <a href="{{ route('labours.index') }}" class="py-1 transition {{ request()->routeIs('labours.*') ? 'text-[#e2b879] border-b-2 border-[#e2b879] font-semibold' : 'text-stone-300 hover:text-white' }}">Employee</a>
                <a href="{{ route('projects.index') }}" class="py-1 transition {{ request()->routeIs('projects.*') ? 'text-[#e2b879] border-b-2 border-[#e2b879] font-semibold' : 'text-stone-300 hover:text-white' }}">Projects</a>
                <a href="{{ route('project-attendance.index') }}" class="py-1 transition {{ request()->routeIs('project-attendance.*') ? 'text-[#e2b879] border-b-2 border-[#e2b879] font-semibold' : 'text-stone-300 hover:text-white' }}">Attendance</a>
                <a href="{{ route('project-reports.weekly') }}" class="py-1 transition {{ request()->routeIs('project-reports.*') ? 'text-[#e2b879] border-b-2 border-[#e2b879] font-semibold' : 'text-stone-300 hover:text-white' }}">Weekly Reports</a>
            </nav>
            @endif

            <!-- Right Actions -->
            <div class="flex items-center gap-2.5">
                <button type="button" onclick="toggleNightTheme()" id="theme-toggle" title="Toggle Dark/Light Mode"
                        class="w-9 h-9 rounded-full bg-[#211e18] border border-[#3a3326] text-amber-300 hover:bg-[#2c271f] flex items-center justify-center text-sm transition">
                    🌙
                </button>
                <a href="{{ route('profile.index') }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#211e18] border border-[#3a3326] text-xs font-medium text-stone-200 hover:border-[#b59862] transition">
                    <span class="w-5 h-5 rounded-full bg-[#b59862] text-white font-bold text-[10px] flex items-center justify-center">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                    <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                </a>
                @if(!auth()->user()->isSuperAdmin())
                <a href="{{ route('project-attendance.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-gradient-to-r from-[#d4a359] to-[#e2b879] hover:opacity-90 text-[#141311] text-xs font-extrabold tracking-wide uppercase shadow-md transition">
                    Mark Attendance &rarr;
                </a>
                @endif
            </div>
        </header>

        <!-- Skeleton Loader -->
        <div id="page-skeleton" class="p-4 sm:p-6 space-y-5 animate-pulse no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="h-28 rounded-2xl bg-[#191815] border border-[#2b261d]"></div>
                <div class="h-28 rounded-2xl bg-[#191815] border border-[#2b261d]"></div>
                <div class="h-28 rounded-2xl bg-[#191815] border border-[#2b261d]"></div>
                <div class="h-28 rounded-2xl bg-[#191815] border border-[#2b261d]"></div>
            </div>
            <div class="h-72 rounded-2xl bg-[#191815] border border-[#2b261d]"></div>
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

    function toggleNightTheme() {
        const isDark = document.body.classList.toggle('dark-mode');
        localStorage.setItem('ems_theme', isDark ? 'dark' : 'light');
        const btn = document.getElementById('theme-toggle');
        if (btn) {
            btn.textContent = isDark ? '☀️ Light' : '🌙 Dark';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (localStorage.getItem('ems_theme') === 'dark') {
            document.body.classList.add('dark-mode');
            const btn = document.getElementById('theme-toggle');
            if (btn) btn.textContent = '☀️ Light';
        }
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
    });
</script>
@stack('scripts')
</body>
</html>
