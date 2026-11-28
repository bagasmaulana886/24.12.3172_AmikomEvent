<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — AmikomEventHub')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#F5F2FF',
                            100: '#EDE8FF',
                            500: '#7C3AED',
                            600: '#5B21B6',
                            700: '#4C1D95',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: #F4F5F7;
            color: #0F172A;
            -webkit-font-smoothing: antialiased;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Backoffice Motion System */
        @keyframes adminPageIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes adminCardIn {
            from { opacity: 0; transform: translateY(12px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .anim-admin-main {
            animation: adminPageIn 0.42s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-card {
            animation: adminCardIn 0.45s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-d1 { animation-delay: 50ms; }
        .anim-d2 { animation-delay: 100ms; }
        .anim-d3 { animation-delay: 150ms; }
        .anim-d4 { animation-delay: 200ms; }

        @media (prefers-reduced-motion: reduce) {
            .anim-admin-main, .anim-card {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="min-h-screen flex bg-[#F4F5F7] text-slate-900">

    <!-- Mobile Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs hidden lg:hidden transition-opacity"></div>

    <!-- Sidebar -->
    <aside id="admin-sidebar"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-[#111318] text-slate-300 flex flex-col border-r border-slate-800 transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-transform duration-200">
        <!-- Brand -->
        <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800/90 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 group">
                <span class="w-8 h-8 rounded-lg bg-brand-500 text-white flex items-center justify-center group-hover:-rotate-3 transition-transform">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                    </svg>
                </span>
                <div class="leading-none">
                    <span class="block text-sm font-extrabold text-white tracking-tight">AmikomEventHub</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-widest text-slate-400 mt-0.5">Bagas Maulana</span>
                </div>
            </a>
            <button type="button" id="close-sidebar-btn" class="lg:hidden p-1.5 text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Nav Links -->
        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
            <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600 text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white hover:translate-x-0.5' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.events.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('admin.events.*') ? 'bg-brand-600 text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white hover:translate-x-0.5' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.events.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Kelola Event
            </a>

            <a href="{{ route('admin.categories.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('admin.categories.*') ? 'bg-brand-600 text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white hover:translate-x-0.5' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                Kategori
            </a>

            <a href="{{ route('admin.partners.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('admin.partners.*') ? 'bg-brand-600 text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white hover:translate-x-0.5' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.partners.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Manajemen Partner
            </a>

            <a href="{{ route('admin.transactions.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150 {{ request()->routeIs('admin.transactions.*') ? 'bg-brand-600 text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white hover:translate-x-0.5' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.transactions.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Laporan Transaksi
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-800/90 space-y-2 shrink-0">
            <a href="{{ route('home') }}"
                class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-slate-300 hover:bg-slate-800 hover:text-white transition">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                Lihat Halaman Publik
            </a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-rose-300 hover:bg-rose-500/15 hover:text-rose-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Bar -->
        <header class="h-16 bg-white/95 backdrop-blur-xs border-b border-slate-200 px-4 sm:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="open-sidebar-btn" aria-label="Buka navigasi"
                    class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="text-sm font-bold text-slate-800 truncate">@yield('page_title', 'Panel Administrasi')</span>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold text-slate-800">{{ auth()->user()->name ?? 'Bagas Maulana' }}</p>
                    <p class="text-[11px] text-slate-500">{{ auth()->user()->email ?? 'admin@amikom.ac.id' }}</p>
                </div>
                <div class="w-9 h-9 rounded-lg bg-brand-50 border border-brand-200 text-brand-700 font-extrabold text-xs flex items-center justify-center">
                    {{ strtoupper(substr(auth()->user()->name ?? 'BM', 0, 2)) }}
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto anim-admin-main">
            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('open-sidebar-btn');
            const closeBtn = document.getElementById('close-sidebar-btn');

            function toggleSidebar(open) {
                sidebar?.classList.toggle('-translate-x-full', !open);
                backdrop?.classList.toggle('hidden', !open);
            }

            openBtn?.addEventListener('click', () => toggleSidebar(true));
            closeBtn?.addEventListener('click', () => toggleSidebar(false));
            backdrop?.addEventListener('click', () => toggleSidebar(false));

            // Smooth counter roll-up for dashboard stats
            document.querySelectorAll('[data-count]').forEach((el) => {
                const target = parseInt(el.getAttribute('data-count'), 10);
                if (isNaN(target) || target <= 0) return;
                const duration = 550;
                const start = performance.now();
                function step(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.round(target * eased).toLocaleString('id-ID');
                    if (progress < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
