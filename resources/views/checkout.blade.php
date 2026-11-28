@extends('layouts.app')

@section('title', 'Checkout — ' . $event->title)

@section('content')
    @php
        $posterUrl = ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
            ? asset('storage/' . $event->poster_path)
            : asset('assets/concert.png');
        $serviceFee = 5000;
        $totalAmount = $event->price + $serviceFee;
    @endphp

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <!-- Back & Step Indicator -->
        <div class="anim-fade-up flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <a href="{{ route('events.show', $event->id) }}"
                    class="group inline-flex items-center gap-1.5 text-sm font-semibold text-stone-600 hover:text-brand-600 transition-colors mb-2">
                    <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Detail Event
                </a>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink">Checkout Pemesanan</h1>
            </div>

            <!-- Progress Steps -->
            <ol class="flex items-center gap-2 text-xs font-semibold">
                <li class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-600 text-white shadow-xs">
                    <span class="font-mono">1</span> Data Pemesan
                </li>
                <span class="text-stone-300">/</span>
                <li class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-stone-200 text-stone-500">
                    <span class="font-mono">2</span> Pembayaran
                </li>
                <span class="text-stone-300">/</span>
                <li class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-stone-200 text-stone-500">
                    <span class="font-mono">3</span> E-Ticket
                </li>
            </ol>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Guest Checkout Form -->
            <div class="anim-fade-up anim-delay-1 lg:col-span-7 bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-xs">
                <div class="flex items-center justify-between gap-4 pb-5 mb-6 border-b border-stone-100">
                    <div>
                        <h2 class="text-lg font-extrabold text-ink">Informasi Pemesan</h2>
                        <p class="text-xs text-stone-500 mt-0.5">E-Ticket akan dikirim langsung ke alamat email yang Anda daftarkan.</p>
                    </div>
                    <span class="shrink-0 px-2.5 py-1 rounded-md bg-stone-100 text-stone-600 text-[11px] font-bold uppercase tracking-wider">
                        Guest Checkout
                    </span>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 anim-scale-in">
                        <p class="text-sm font-bold mb-1">Periksa kembali data Anda:</p>
                        <ul class="text-xs space-y-1 list-disc list-inside text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 anim-scale-in">
                        <p class="text-sm font-bold mb-1">Gagal Memproses Transaksi</p>
                        <p class="text-xs text-rose-700">{{ session('error') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('checkout.process', $event->id) }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="customer_name" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">
                            Nama Lengkap
                        </label>
                        <input id="customer_name" name="customer_name" type="text"
                            placeholder="Contoh: Bagas Maulana"
                            value="{{ old('customer_name') }}"
                            class="w-full px-4 py-3 bg-white border border-stone-300 rounded-xl text-sm font-medium text-ink placeholder:text-stone-400 focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 transition @error('customer_name') border-rose-500 @enderror"
                            required>
                        @error('customer_name')
                            <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="customer_email" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">
                                Email Aktif
                            </label>
                            <input id="customer_email" name="customer_email" type="email"
                                placeholder="nama@email.com"
                                value="{{ old('customer_email') }}"
                                class="w-full px-4 py-3 bg-white border border-stone-300 rounded-xl text-sm font-medium text-ink placeholder:text-stone-400 focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 transition @error('customer_email') border-rose-500 @enderror"
                                required>
                            @error('customer_email')
                                <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                            <p class="text-[11px] text-stone-400 mt-1.5">Digunakan untuk pengiriman E-Ticket &amp; invoice.</p>
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">
                                Nomor WhatsApp
                            </label>
                            <input id="customer_phone" name="customer_phone" type="tel"
                                placeholder="0812xxxxxxxx"
                                value="{{ old('customer_phone') }}"
                                class="w-full px-4 py-3 bg-white border border-stone-300 rounded-xl text-sm font-medium text-ink placeholder:text-stone-400 focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 transition @error('customer_phone') border-rose-500 @enderror"
                                required>
                            @error('customer_phone')
                                <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                            <p class="text-[11px] text-stone-400 mt-1.5">Untuk konfirmasi jadwal atau perubahan lokasi.</p>
                        </div>
                    </div>

                    <div class="pt-3">
                        <button type="submit"
                            class="group w-full py-3.5 px-6 bg-brand-600 text-white rounded-xl font-bold text-base hover:bg-brand-700 active:scale-[0.98] transition-all shadow-sm flex items-center justify-center gap-2">
                            Lanjut ke Pembayaran
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                        <p class="text-center text-xs text-stone-400 mt-3">
                            Dengan melanjutkan, Anda menyetujui ketentuan tiket yang berlaku pada acara ini.
                        </p>
                    </div>
                </form>
            </div>

            <!-- Right: Order Summary -->
            <aside class="anim-fade-up anim-delay-2 lg:col-span-5 lg:sticky lg:top-24 bg-white rounded-2xl border border-stone-200 p-6 sm:p-7 shadow-xs space-y-6">
                <h2 class="text-base font-extrabold text-ink pb-4 border-b border-stone-100">Ringkasan Pesanan</h2>

                <div class="flex gap-4 items-start">
                    <img src="{{ $posterUrl }}" alt="{{ $event->title }}"
                        class="w-20 h-20 rounded-xl object-cover shrink-0 border border-stone-200">
                    <div class="min-w-0">
                        <span class="inline-block text-[11px] font-bold text-brand-700 uppercase tracking-wider">
                            {{ $event->category->name ?? 'Event' }}
                        </span>
                        <h3 class="font-extrabold text-base text-ink leading-snug line-clamp-2 mt-0.5">{{ $event->title }}</h3>
                        <p class="text-xs text-stone-500 mt-1">
                            {{ \Carbon\Carbon::parse($event->date)->format('d M Y, H:i') }} WIB
                        </p>
                        <p class="text-xs text-stone-500 truncate">{{ $event->location }}</p>
                    </div>
                </div>

                <div class="pt-5 border-t border-stone-100 space-y-3 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>1 &times; Tiket Masuk</span>
                        <span class="font-mono tabular-nums font-semibold text-ink">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Biaya Layanan Platform</span>
                        <span class="font-mono tabular-nums font-semibold text-ink">Rp {{ number_format($serviceFee, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-baseline pt-4 border-t border-stone-200">
                        <span class="text-sm font-bold text-ink">Total Pembayaran</span>
                        <span class="text-2xl font-extrabold text-brand-700 font-mono tabular-nums">
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="rounded-xl bg-stone-50 border border-stone-200/80 p-3.5 flex items-center gap-3 text-xs text-stone-600">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Transaksi diproses aman dengan enkripsi melalui payment gateway Midtrans.</span>
                </div>
            </aside>
        </div>
    </main>
@endsection
