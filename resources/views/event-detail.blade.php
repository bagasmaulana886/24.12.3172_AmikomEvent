@extends('layouts.app')

@section('title', $event->title . ' — AmikomEventHub')

@section('content')
    @php
        $eventDate = \Carbon\Carbon::parse($event->date);
        $posterUrl = ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
            ? asset('storage/' . $event->poster_path)
            : asset('assets/concert.png');
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="anim-fade-up flex items-center gap-2 text-xs sm:text-sm font-medium text-stone-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-ink transition-colors">Beranda</a>
            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            @if($event->category)
                <a href="{{ route('home', ['category' => $event->category->slug]) }}#events" class="hover:text-ink transition-colors">
                    {{ $event->category->name }}
                </a>
                <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            @endif
            <span class="text-ink font-semibold truncate">{{ $event->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <!-- Left Content: Poster & Description -->
            <div class="lg:col-span-7 space-y-8">
                <!-- Poster Frame -->
                <div class="anim-scale-in bg-white rounded-2xl border border-stone-200 p-3 shadow-xs">
                    <div class="relative overflow-hidden rounded-xl bg-stone-100 aspect-[16/10] group">
                        <img src="{{ $posterUrl }}" alt="{{ $event->title }}"
                            class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-500">
                    </div>
                </div>

                <!-- Title & Key Meta -->
                <div class="anim-fade-up anim-delay-1 space-y-4">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="px-3 py-1 rounded-md bg-brand-50 text-brand-700 border border-brand-200 text-xs font-bold uppercase tracking-wider">
                            {{ $event->category->name ?? 'Event' }}
                        </span>
                        @if($event->stock > 0)
                            <span class="px-3 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold">
                                Tersedia &middot; {{ $event->stock }} Tiket
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-md bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold">
                                Tiket Habis
                            </span>
                        @endif
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-ink leading-tight">
                        {{ $event->title }}
                    </h1>
                </div>

                <!-- Event Description -->
                <div data-reveal class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 space-y-4">
                    <h2 class="text-lg font-extrabold text-ink">Tentang Acara</h2>
                    <div class="text-stone-600 text-sm sm:text-base leading-relaxed space-y-3">
                        {!! nl2br(e($event->description ?: 'Detail lengkap mengenai susunan acara dan narasumber akan segera diperbarui oleh penyelenggara.')) !!}
                    </div>
                </div>

                <!-- Ticket Policies -->
                <div data-reveal data-reveal-delay="80" class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 space-y-4">
                    <h2 class="text-lg font-extrabold text-ink">Ketentuan &amp; Informasi Tiket</h2>
                    <ul class="space-y-3 text-sm text-stone-600">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>E-Ticket resmi berisi kode QR akan diterbitkan otomatis setelah pembayaran terkonfirmasi dan dikirim ke email pemesan.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Tunjukkan E-Ticket dalam bentuk digital atau cetak pada meja registrasi saat check-in di lokasi acara.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Tiket yang sudah dibeli bersifat final dan tidak dapat dibatalkan atau diuangkan kembali (non-refundable).</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Column: Sticky Booking Card -->
            <aside class="lg:col-span-5 lg:sticky lg:top-24 space-y-5 anim-fade-up anim-delay-2">
                <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-7 shadow-sm space-y-6">
                    <!-- Price Header -->
                    <div class="pb-5 border-b border-stone-100 flex items-baseline justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-stone-400">Harga Tiket</p>
                            <p class="text-3xl font-extrabold text-ink font-mono tabular-nums mt-1">
                                {{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}
                            </p>
                        </div>
                        <span class="text-xs font-medium text-stone-500">per peserta</span>
                    </div>

                    <!-- Schedule & Venue Metadata -->
                    <div class="space-y-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Tanggal &amp; Waktu</p>
                                <p class="text-sm font-bold text-ink mt-0.5">{{ $eventDate->format('d F Y') }}</p>
                                <p class="text-xs text-stone-500">Pukul {{ $eventDate->format('H:i') }} WIB – Selesai</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Lokasi Acara</p>
                                <p class="text-sm font-bold text-ink mt-0.5">{{ $event->location }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Sisa Kuota</p>
                                <p class="text-sm font-bold text-ink mt-0.5 tabular-nums">{{ $event->stock }} Tiket Tersedia</p>
                            </div>
                        </div>
                    </div>

                    <!-- CTA -->
                    <div class="pt-2 space-y-3">
                        @if($event->stock > 0)
                            <a href="{{ route('checkout', $event->id) }}"
                                class="group w-full flex items-center justify-center gap-2 py-3.5 px-6 bg-brand-600 text-white rounded-xl font-bold text-base hover:bg-brand-700 active:scale-[0.98] transition-all shadow-sm">
                                Pesan Tiket Sekarang
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        @else
                            <button type="button" disabled
                                class="w-full py-3.5 px-6 bg-stone-200 text-stone-500 rounded-xl font-bold text-base cursor-not-allowed">
                                Kuota Tiket Habis
                            </button>
                        @endif
                        <p class="text-xs text-center text-stone-500">
                            Tanpa perlu buat akun &middot; Pembayaran aman via Midtrans
                        </p>
                    </div>
                </div>

                <!-- Organizer Box -->
                <div class="bg-white rounded-2xl border border-stone-200 p-5 flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-ink text-white flex items-center justify-center font-extrabold text-sm shrink-0">
                        BM
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Penyelenggara</p>
                        <p class="text-sm font-bold text-ink truncate">Bagas Maulana &middot; AmikomEventHub</p>
                        <p class="text-xs text-emerald-700 font-medium">Terverifikasi Kampus</p>
                    </div>
                </div>
            </aside>
        </div>
    </main>
@endsection
