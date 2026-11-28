@extends('layouts.app')

@section('content')
    @php
        $activeCategory = request('category');
        $featuredEvent = $events->first();
        $fallbackPosters = [
            asset('assets/concert.png'),
            asset('assets/workshop.png'),
            asset('assets/hackathon.png'),
        ];
    @endphp

    <!-- Hero Section -->
    <section class="border-b border-stone-200/80 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Copy -->
                <div class="lg:col-span-7 space-y-7">
                    <div class="anim-fade-up inline-flex items-center gap-2.5 px-3 py-1 rounded-full bg-brand-50 border border-brand-200/70 text-brand-700 text-xs font-bold tracking-wide uppercase">
                        <span class="relative flex h-2 w-2">
                            <span class="anim-pulse-dot absolute inline-flex h-full w-full rounded-full bg-brand-500"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-600"></span>
                        </span>
                        Portal Resmi Event &amp; Ticketing Kampus
                    </div>

                    <h1 class="anim-fade-up anim-delay-1 text-4xl sm:text-5xl lg:text-[3.5rem] font-extrabold tracking-tight text-ink leading-[1.08]">
                        Temukan acara seru, amankan tiketmu dalam hitungan detik.
                    </h1>

                    <p class="anim-fade-up anim-delay-2 text-base sm:text-lg text-stone-600 max-w-xl leading-relaxed">
                        Mulai dari seminar teknologi, konser musik kampus, hingga turnamen e-sports. Pesan langsung tanpa perlu buat akun, bayar aman lewat Midtrans, dan terima E-Ticket instan.
                    </p>

                    <div class="anim-fade-up anim-delay-3 flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="#events"
                            class="group inline-flex items-center gap-2 px-6 py-3.5 bg-brand-600 text-white rounded-xl font-bold text-sm sm:text-base hover:bg-brand-700 active:scale-[0.98] transition-all shadow-sm">
                            Lihat Jadwal Event
                            <svg class="w-4 h-4 group-hover:translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                        <a href="#cara-pesan"
                            class="inline-flex items-center gap-2 px-6 py-3.5 bg-stone-100 text-ink rounded-xl font-semibold text-sm sm:text-base hover:bg-stone-200/80 active:scale-[0.98] transition-all">
                            Cara Pemesanan
                        </a>
                    </div>

                    <!-- Concise Live Metrics -->
                    <div class="anim-fade-up anim-delay-4 pt-6 border-t border-stone-200 grid grid-cols-3 gap-6 max-w-lg">
                        <div>
                            <p class="text-2xl font-extrabold text-ink tabular-nums" data-count="{{ $events->count() }}">{{ $events->count() }}</p>
                            <p class="text-xs font-medium text-stone-500 mt-0.5">Event Mendatang</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-ink tabular-nums" data-count="{{ $categories->count() }}">{{ $categories->count() }}</p>
                            <p class="text-xs font-medium text-stone-500 mt-0.5">Kategori Pilihan</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-ink tabular-nums" data-count="{{ $partners->count() }}" data-suffix="+">{{ $partners->count() }}+</p>
                            <p class="text-xs font-medium text-stone-500 mt-0.5">Mitra &amp; Komunitas</p>
                        </div>
                    </div>
                </div>

                <!-- Right Featured Event Spotlight -->
                <div class="lg:col-span-5 anim-scale-in anim-delay-2">
                    @if($featuredEvent)
                        @php
                            $featuredPoster = ($featuredEvent->poster_path && Storage::disk('public')->exists($featuredEvent->poster_path))
                                ? asset('storage/' . $featuredEvent->poster_path)
                                : $fallbackPosters[0];
                        @endphp
                        <div class="bg-canvas rounded-2xl border border-stone-200 p-4 shadow-sm hover:shadow-md transition-shadow duration-300">
                            <div class="flex items-center justify-between px-1 pb-3">
                                <span class="text-[11px] font-bold uppercase tracking-widest text-stone-500">Sorotan Terdekat</span>
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    Tiket Tersedia
                                </span>
                            </div>

                            <a href="{{ route('events.show', $featuredEvent->id) }}" class="block group">
                                <div class="relative overflow-hidden rounded-xl aspect-[4/3] bg-stone-200">
                                    <img src="{{ $featuredPoster }}" alt="{{ $featuredEvent->title }}"
                                        class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500 ease-out">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/10 to-transparent"></div>
                                    <div class="absolute bottom-3.5 left-3.5 right-3.5 text-white">
                                        <span class="inline-block px-2.5 py-0.5 bg-white/20 backdrop-blur-md border border-white/25 rounded text-[11px] font-bold uppercase tracking-wider mb-1.5">
                                            {{ $featuredEvent->category->name ?? 'Event' }}
                                        </span>
                                        <h2 class="text-lg font-extrabold leading-snug line-clamp-2">{{ $featuredEvent->title }}</h2>
                                    </div>
                                </div>
                            </a>

                            <div class="mt-4 px-1 flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-stone-500 truncate">
                                        {{ \Carbon\Carbon::parse($featuredEvent->date)->format('d M Y, H:i') }} WIB &middot; {{ $featuredEvent->location }}
                                    </p>
                                    <p class="text-lg font-extrabold text-brand-700 font-mono tabular-nums mt-0.5">
                                        {{ $featuredEvent->price > 0 ? 'Rp ' . number_format($featuredEvent->price, 0, ',', '.') : 'Gratis' }}
                                    </p>
                                </div>
                                <a href="{{ route('events.show', $featuredEvent->id) }}"
                                    class="shrink-0 px-4 py-2.5 bg-ink text-white text-xs font-bold rounded-lg hover:bg-brand-600 active:scale-[0.98] transition-all">
                                    Pesan Tiket
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="bg-canvas rounded-2xl border border-stone-200 p-4 shadow-sm">
                            <div class="flex items-center justify-between px-1 pb-3">
                                <span class="text-[11px] font-bold uppercase tracking-widest text-stone-500">Galeri Acara Kampus</span>
                                <span class="text-[11px] font-semibold text-brand-700 bg-brand-50 border border-brand-200 px-2.5 py-0.5 rounded-md">AmikomEventHub</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="overflow-hidden rounded-xl group">
                                    <img src="{{ asset('assets/concert.png') }}" alt="Konser Musik" class="w-full aspect-[4/5] object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                                <div class="space-y-3">
                                    <div class="overflow-hidden rounded-xl group">
                                        <img src="{{ asset('assets/workshop.png') }}" alt="Workshop Teknologi" class="w-full aspect-square object-cover group-hover:scale-105 transition-transform duration-500">
                                    </div>
                                    <div class="overflow-hidden rounded-xl group">
                                        <img src="{{ asset('assets/hackathon.png') }}" alt="Kompetisi & Hackathon" class="w-full aspect-[4/3] object-cover group-hover:scale-105 transition-transform duration-500">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section id="events" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div id="kategori" data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-brand-600 mb-1.5">Kalender Acara</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink">Event Mendatang</h2>
                <p class="text-sm text-stone-600 mt-1">Pilih kategori atau cari acara sesuai minatmu.</p>
            </div>

            <!-- Live Filter & Sort Controls -->
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <div class="relative flex-1 sm:w-64">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="search" id="event-search" placeholder="Cari judul atau lokasi..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-stone-200 rounded-xl focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 transition">
                </div>
                <select id="event-sort"
                    class="px-3.5 py-2.5 text-sm font-medium bg-white border border-stone-200 rounded-xl text-stone-700 focus:outline-none focus:border-brand-600 transition">
                    <option value="default">Urutkan: Terdekat</option>
                    <option value="price-asc">Harga: Termurah</option>
                    <option value="price-desc">Harga: Termahal</option>
                </select>
            </div>
        </div>

        <!-- Category Tabs -->
        <div data-reveal data-reveal-delay="60" class="mb-8 flex items-center gap-2 overflow-x-auto pb-2">
            <a href="{{ route('home') }}#events"
                class="shrink-0 px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 {{ empty($activeCategory) ? 'bg-ink text-white shadow-xs' : 'bg-white text-stone-600 border border-stone-200 hover:border-stone-300 hover:text-ink hover:-translate-y-0.5' }}">
                Semua Event
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('home', ['category' => $cat->slug]) }}#events"
                    class="shrink-0 px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 {{ $activeCategory === $cat->slug ? 'bg-ink text-white shadow-xs' : 'bg-white text-stone-600 border border-stone-200 hover:border-stone-300 hover:text-ink hover:-translate-y-0.5' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- Events Grid -->
        @if($events->isEmpty())
            <div data-reveal class="bg-white border border-stone-200 rounded-2xl p-12 text-center">
                <div class="w-12 h-12 rounded-xl bg-stone-100 text-stone-500 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink">Belum ada event tersedia</h3>
                <p class="text-sm text-stone-500 mt-1 max-w-md mx-auto">
                    @if($activeCategory)
                        Tidak ada jadwal event mendatang pada kategori ini. Coba lihat seluruh event yang tersedia.
                    @else
                        Jadwal event baru akan segera dipublikasikan. Nantikan pembaruan selanjutnya.
                    @endif
                </p>
                @if($activeCategory)
                    <a href="{{ route('home') }}#events"
                        class="inline-flex items-center mt-5 px-5 py-2.5 bg-brand-600 text-white text-sm font-bold rounded-xl hover:bg-brand-700 transition">
                        Tampilkan Semua Event
                    </a>
                @endif
            </div>
        @else
            <div id="events-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($events as $event)
                    @php
                        $posterUrl = ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                            ? asset('storage/' . $event->poster_path)
                            : $fallbackPosters[$loop->index % count($fallbackPosters)];
                        $eventDate = \Carbon\Carbon::parse($event->date);
                    @endphp
                    <article
                        data-reveal
                        data-reveal-delay="{{ ($loop->index % 3) * 80 }}"
                        class="event-card group bg-white rounded-2xl border border-stone-200/90 overflow-hidden flex flex-col hover:border-stone-300 hover:-translate-y-1 hover:shadow-xl transition-all duration-300 ease-out"
                        data-title="{{ strtolower($event->title) }}"
                        data-location="{{ strtolower($event->location) }}"
                        data-price="{{ (int) $event->price }}"
                        data-order="{{ $loop->index }}">
                        <!-- Poster -->
                        <a href="{{ route('events.show', $event->id) }}" class="relative block aspect-[16/10] bg-stone-100 overflow-hidden">
                            <img src="{{ $posterUrl }}" alt="{{ $event->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">

                            <!-- Date Stamp -->
                            <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-xs rounded-lg px-2.5 py-1.5 text-center shadow-xs border border-stone-200/60 min-w-[46px]">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-brand-600 leading-none">{{ $eventDate->format('M') }}</span>
                                <span class="block text-base font-extrabold text-ink leading-tight mt-0.5 tabular-nums">{{ $eventDate->format('d') }}</span>
                            </div>

                            <!-- Category Tag -->
                            <span class="absolute top-3 right-3 px-2.5 py-1 bg-ink/80 backdrop-blur-xs text-white rounded-md text-[11px] font-semibold">
                                {{ $event->category->name ?? 'Event' }}
                            </span>
                        </a>

                        <!-- Body -->
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-2 text-xs text-stone-500 mb-2">
                                <span class="font-medium">{{ $eventDate->format('d M Y • H:i') }} WIB</span>
                                @if($event->stock <= 0)
                                    <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 font-semibold">Habis</span>
                                @elseif($event->stock <= 15)
                                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 font-semibold">Sisa {{ $event->stock }}</span>
                                @endif
                            </div>

                            <h3 class="text-lg font-extrabold text-ink leading-snug line-clamp-2 group-hover:text-brand-600 transition-colors">
                                <a href="{{ route('events.show', $event->id) }}">{{ $event->title }}</a>
                            </h3>

                            <p class="mt-2 text-sm text-stone-500 flex items-center gap-1.5 line-clamp-1">
                                <svg class="w-4 h-4 shrink-0 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="truncate">{{ $event->location }}</span>
                            </p>

                            <div class="mt-auto pt-4 mt-5 border-t border-stone-100 flex items-center justify-between gap-3">
                                <div>
                                    <span class="block text-[11px] font-medium text-stone-400">Mulai dari</span>
                                    <span class="text-lg font-extrabold text-ink font-mono tabular-nums">
                                        {{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}
                                    </span>
                                </div>
                                <a href="{{ route('events.show', $event->id) }}"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-bold bg-brand-50 text-brand-700 group-hover:bg-brand-600 group-hover:text-white transition-colors duration-200">
                                    Detail Event
                                    <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Empty Search State (JS toggled) -->
            <div id="events-empty-search" class="hidden bg-white border border-stone-200 rounded-2xl p-10 text-center mt-4">
                <p class="font-bold text-ink">Tidak ditemukan event yang cocok dengan pencarianmu.</p>
                <p class="text-sm text-stone-500 mt-1">Coba kata kunci judul atau lokasi yang berbeda.</p>
            </div>
        @endif
    </section>

    <!-- How It Works Section -->
    <section id="cara-pesan" class="bg-white border-y border-stone-200/80 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-reveal class="max-w-2xl mb-10">
                <p class="text-xs font-bold uppercase tracking-widest text-brand-600 mb-1.5">Alur Pemesanan</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink">Pesan tiket tanpa perlu registrasi akun</h2>
                <p class="text-sm text-stone-600 mt-2">Proses cepat dari pemilihan acara hingga E-Ticket masuk ke email dan siap dipindai di lokasi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div data-reveal data-reveal-delay="0" class="bg-canvas rounded-2xl border border-stone-200 p-6 hover:-translate-y-1 hover:border-stone-300 hover:shadow-md transition-all duration-300">
                    <span class="inline-block font-mono text-xs font-bold text-brand-700 bg-brand-50 border border-brand-200 px-2.5 py-1 rounded-md mb-4">01</span>
                    <h3 class="text-lg font-extrabold text-ink mb-2">Pilih Event &amp; Jadwal</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">Telusuri daftar acara kampus dan komunitas, periksa kuota tiket tersisa, serta detail lokasi pelaksanaan.</p>
                </div>
                <div data-reveal data-reveal-delay="90" class="bg-canvas rounded-2xl border border-stone-200 p-6 hover:-translate-y-1 hover:border-stone-300 hover:shadow-md transition-all duration-300">
                    <span class="inline-block font-mono text-xs font-bold text-brand-700 bg-brand-50 border border-brand-200 px-2.5 py-1 rounded-md mb-4">02</span>
                    <h3 class="text-lg font-extrabold text-ink mb-2">Isi Data &amp; Bayar</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">Lengkapi nama, email aktif, dan nomor WhatsApp tanpa login, lalu selesaikan pembayaran melalui Midtrans.</p>
                </div>
                <div data-reveal data-reveal-delay="180" class="bg-canvas rounded-2xl border border-stone-200 p-6 hover:-translate-y-1 hover:border-stone-300 hover:shadow-md transition-all duration-300">
                    <span class="inline-block font-mono text-xs font-bold text-brand-700 bg-brand-50 border border-brand-200 px-2.5 py-1 rounded-md mb-4">03</span>
                    <h3 class="text-lg font-extrabold text-ink mb-2">Terima E-Ticket QR</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">E-Ticket resmi langsung terbit dengan kode QR unik untuk check-in di pintu masuk dan salinan PDF siap cetak.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section id="partner" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-6">
        <div data-reveal class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-stone-500 mb-1">Kolaborasi</p>
                <h2 class="text-2xl font-extrabold tracking-tight text-ink">Partner &amp; Pendukung Acara</h2>
            </div>
            <p class="text-sm text-stone-500">Organisasi dan mitra yang berkolaborasi bersama AmikomEventHub.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @forelse($partners as $partner)
                <div data-reveal data-reveal-delay="{{ ($loop->index % 6) * 50 }}"
                    class="bg-white rounded-xl border border-stone-200/90 p-4 flex flex-col items-center justify-center text-center hover:border-stone-300 hover:-translate-y-0.5 hover:shadow-sm transition-all duration-200">
                    <img src="{{ $partner->logo_url }}"
                         alt="Logo {{ $partner->name }}"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                         class="w-14 h-14 object-cover rounded-lg mb-3 bg-stone-100">
                    <div style="display:none" class="w-14 h-14 rounded-lg mb-3 bg-brand-50 text-brand-700 font-extrabold text-lg items-center justify-center">
                        {{ strtoupper(substr($partner->name, 0, 2)) }}
                    </div>
                    <p class="text-xs font-bold text-stone-700 line-clamp-1">{{ $partner->name }}</p>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl border border-stone-200 p-8 text-center text-sm text-stone-500">
                    Belum ada partner terdaftar saat ini.
                </div>
            @endforelse
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const searchInput = document.getElementById('event-search');
        const sortSelect = document.getElementById('event-sort');
        const grid = document.getElementById('events-grid');
        const emptyState = document.getElementById('events-empty-search');
        if (!grid) return;

        const cards = Array.from(grid.querySelectorAll('.event-card'));

        function applyFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            const sortMode = sortSelect?.value || 'default';

            const sorted = [...cards].sort((a, b) => {
                if (sortMode === 'price-asc') return Number(a.dataset.price) - Number(b.dataset.price);
                if (sortMode === 'price-desc') return Number(b.dataset.price) - Number(a.dataset.price);
                return Number(a.dataset.order) - Number(b.dataset.order);
            });

            let visibleCount = 0;
            sorted.forEach(card => {
                grid.appendChild(card);
                const matches = !q || card.dataset.title.includes(q) || card.dataset.location.includes(q);
                card.classList.toggle('hidden', !matches);
                if (matches) visibleCount++;
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        }

        searchInput?.addEventListener('input', applyFilters);
        sortSelect?.addEventListener('change', applyFilters);
    })();
</script>
@endpush
