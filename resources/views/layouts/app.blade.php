<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AmikomEventHub — Platform Tiket Event Kampus & Komunitas')</title>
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
                            200: '#DDD5FE',
                            400: '#A78BFA',
                            500: '#7C3AED',
                            600: '#5B21B6',
                            700: '#4C1D95',
                            900: '#2E1065',
                        },
                        canvas: '#F7F6F2',
                        ink: '#14161D',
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
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F7F6F2;
            color: #14161D;
            -webkit-font-smoothing: antialiased;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Motion System */
        @keyframes fadeUpIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes scaleFadeIn {
            from {
                opacity: 0;
                transform: scale(0.97) translateY(8px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        @keyframes subtlePulse {
            0%, 100% { transform: scale(1); opacity: 0.75; }
            50% { transform: scale(1.35); opacity: 0.25; }
        }
        @keyframes checkDraw {
            from { stroke-dashoffset: 48; }
            to { stroke-dashoffset: 0; }
        }

        .anim-fade-up {
            animation: fadeUpIn 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-scale-in {
            animation: scaleFadeIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-delay-1 { animation-delay: 80ms; }
        .anim-delay-2 { animation-delay: 160ms; }
        .anim-delay-3 { animation-delay: 240ms; }
        .anim-delay-4 { animation-delay: 320ms; }
        .anim-delay-5 { animation-delay: 400ms; }

        .anim-pulse-dot {
            animation: subtlePulse 2.4s ease-in-out infinite;
        }
        .anim-check-draw {
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: checkDraw 0.65s 0.2s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Scroll Reveal */
        [data-reveal] {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.55s cubic-bezier(0.16, 1, 0.3, 1), transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);
        }
        [data-reveal].is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .anim-fade-up, .anim-scale-in, .anim-pulse-dot, .anim-check-draw {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                stroke-dashoffset: 0 !important;
            }
            [data-reveal] {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="bg-canvas text-ink min-h-screen flex flex-col selection:bg-brand-100 selection:text-brand-700">

    <!-- Top Navigation -->
    <header class="sticky top-0 z-40 bg-[#F7F6F2]/90 backdrop-blur-md border-b border-stone-200/90 transition-shadow duration-200" id="site-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-6">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                <span class="w-9 h-9 rounded-lg bg-brand-600 text-white flex items-center justify-center shadow-sm group-hover:bg-brand-700 group-hover:-rotate-3 transition-all duration-200">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                    </svg>
                </span>
                <div class="leading-none">
                    <span class="block text-base font-extrabold tracking-tight text-ink">Amikom<span class="text-brand-600">EventHub</span></span>
                    <span class="block text-[10px] font-semibold uppercase tracking-widest text-stone-500 mt-0.5">Bagas Maulana</span>
                </div>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-stone-600 whitespace-nowrap">
                <a href="{{ route('home') }}#events" class="{{ request()->routeIs('home') ? 'text-brand-600' : 'hover:text-ink' }} transition-colors">
                    Jelajahi Event
                </a>
                <a href="{{ route('home') }}#kategori" class="hover:text-ink transition-colors">
                    Kategori
                </a>
                <a href="{{ route('home') }}#cara-pesan" class="hover:text-ink transition-colors">
                    Cara Pesan
                </a>
                <a href="{{ route('home') }}#partner" class="hover:text-ink transition-colors">
                    Partner
                </a>
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('admin.login') }}"
                    class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-stone-700 bg-white border border-stone-200 rounded-lg hover:border-stone-300 hover:bg-stone-50 transition whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Panel Admin
                </a>
                <a href="{{ route('home') }}#events"
                    class="inline-flex items-center px-4 py-2 text-xs sm:text-sm font-bold text-white bg-brand-600 rounded-lg hover:bg-brand-700 active:scale-[0.98] transition-all shadow-xs whitespace-nowrap">
                    Cari Tiket
                </a>

                <!-- Mobile Menu Toggle -->
                <button type="button" id="mobile-menu-btn" aria-label="Buka menu"
                    class="lg:hidden p-2 rounded-lg border border-stone-200 bg-white text-stone-700 hover:bg-stone-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-2 anim-fade-up">
            <a href="{{ route('home') }}#events" class="block px-3 py-2 rounded-lg text-sm font-semibold text-stone-700 hover:bg-stone-100">Jelajahi Event</a>
            <a href="{{ route('home') }}#kategori" class="block px-3 py-2 rounded-lg text-sm font-semibold text-stone-700 hover:bg-stone-100">Kategori</a>
            <a href="{{ route('home') }}#cara-pesan" class="block px-3 py-2 rounded-lg text-sm font-semibold text-stone-700 hover:bg-stone-100">Cara Pesan</a>
            <a href="{{ route('home') }}#partner" class="block px-3 py-2 rounded-lg text-sm font-semibold text-stone-700 hover:bg-stone-100">Partner</a>
            <a href="{{ route('admin.login') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-brand-600 hover:bg-brand-50">Masuk Panel Admin</a>
        </div>
    </header>

    <!-- Main Content -->
    <div class="flex-1">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-[#14161D] text-stone-300 border-t border-stone-800 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-lg bg-brand-600 text-white flex items-center justify-center">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                            </svg>
                        </span>
                        <span class="text-lg font-extrabold tracking-tight text-white">Amikom<span class="text-brand-400">EventHub</span></span>
                    </div>
                    <p class="text-sm text-stone-400 leading-relaxed max-w-sm">
                        Portal reservasi dan manajemen tiket acara kampus, seminar teknologi, konser, serta kompetisi kreatif di lingkungan Universitas AMIKOM Yogyakarta.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-stone-400">Navigasi</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('home') }}#events" class="hover:text-white transition-colors">Daftar Event</a></li>
                        <li><a href="{{ route('home') }}#cara-pesan" class="hover:text-white transition-colors">Panduan Pemesanan</a></li>
                        <li><a href="{{ route('admin.login') }}" class="hover:text-white transition-colors">Dashboard Penyelenggara</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-stone-400">Pengelola &amp; Lokasi</h4>
                    <ul class="space-y-2.5 text-sm text-stone-400">
                        <li>Dikelola oleh <strong class="text-stone-200">Bagas Maulana</strong></li>
                        <li>Jl. Ring Road Utara, Condongcatur, Sleman, Yogyakarta</li>
                        <li>Pembayaran terintegrasi Midtrans Gateway</li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-stone-800/80 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-stone-500">
                <p>&copy; {{ date('Y') }} AmikomEventHub &middot; Bagas Maulana. Seluruh hak cipta dilindungi.</p>
                <p>Dibangun dengan Laravel &amp; Midtrans Snap</p>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            // Mobile menu toggle
            document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
                document.getElementById('mobile-menu')?.classList.toggle('hidden');
            });

            // Header elevation on scroll
            const header = document.getElementById('site-header');
            window.addEventListener('scroll', function () {
                if (!header) return;
                header.classList.toggle('shadow-sm', window.scrollY > 12);
            }, { passive: true });

            // Scroll reveal observer
            const revealEls = document.querySelectorAll('[data-reveal]');
            if ('IntersectionObserver' in window && revealEls.length) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            const delay = entry.target.getAttribute('data-reveal-delay');
                            if (delay) entry.target.style.transitionDelay = delay + 'ms';
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });
                revealEls.forEach((el) => observer.observe(el));
            } else {
                revealEls.forEach((el) => el.classList.add('is-visible'));
            }

            // Smooth numeric counter roll-up
            document.querySelectorAll('[data-count]').forEach((el) => {
                const target = parseInt(el.getAttribute('data-count'), 10);
                const suffix = el.getAttribute('data-suffix') || '';
                if (isNaN(target) || target <= 0) return;
                const duration = 650;
                const start = performance.now();
                function step(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.round(target * eased) + suffix;
                    if (progress < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
