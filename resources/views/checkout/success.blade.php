@extends('layouts.app')

@section('title', 'Pembayaran Berhasil — AmikomEventHub')

@section('content')
<main class="max-w-xl mx-auto px-4 sm:px-6 py-12 lg:py-16">
    <!-- Step Indicator -->
    <div class="anim-fade-up flex justify-center mb-8">
        <ol class="flex items-center gap-2 text-xs font-semibold">
            <li class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="font-mono">1</span> Data Pemesan
            </li>
            <span class="text-stone-300">/</span>
            <li class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="font-mono">2</span> Pembayaran
            </li>
            <span class="text-stone-300">/</span>
            <li class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-600 text-white shadow-xs">
                <span class="font-mono">3</span> E-Ticket
            </li>
        </ol>
    </div>

    <div class="anim-scale-in anim-delay-1 bg-white rounded-2xl border border-stone-200 p-6 sm:p-10 shadow-xs text-center space-y-6">
        <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center mx-auto">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path class="anim-check-draw" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="space-y-2">
            <p class="text-xs font-bold uppercase tracking-widest text-emerald-600">Transaksi Selesai</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-ink">Pembayaran Dikonfirmasi</h1>
            <p class="text-sm text-stone-600 leading-relaxed max-w-md mx-auto">
                Pesanan <span class="font-mono font-bold text-ink">{{ $transaction->order_id }}</span> telah diproses. Salinan E-Ticket juga dikirimkan ke <strong class="text-ink">{{ $transaction->customer_email }}</strong>.
            </p>
        </div>

        <div class="rounded-xl bg-canvas border border-stone-200 p-4 text-left text-sm space-y-2">
            <div class="flex justify-between gap-4">
                <span class="text-stone-500">Acara</span>
                <span class="font-bold text-ink text-right">{{ $transaction->event->title ?? '-' }}</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-stone-500">Pemesan</span>
                <span class="font-semibold text-ink text-right">{{ $transaction->customer_name }}</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-stone-500">Total Dibayar</span>
                <span class="font-mono font-bold text-brand-700 tabular-nums">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="space-y-3 pt-2">
            <a href="{{ route('ticket', $transaction->id) }}"
                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-brand-600 text-white rounded-xl font-bold text-sm sm:text-base hover:bg-brand-700 active:scale-[0.98] transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                </svg>
                Lihat &amp; Cetak E-Ticket
            </a>

            <a href="{{ route('home') }}"
                class="w-full inline-flex items-center justify-center px-6 py-3 bg-stone-100 text-stone-700 rounded-xl font-semibold text-sm hover:bg-stone-200/80 transition">
                Kembali ke Beranda
            </a>

            @if((app()->isLocal() || config('app.debug')) && $transaction->status === 'pending')
                <form action="{{ route('checkout.forceSuccess', $transaction->order_id) }}" method="POST" class="pt-2">
                    @csrf
                    <button type="submit"
                        class="w-full px-6 py-2.5 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 transition">
                        Tandai Status Sukses Sekarang (Debug)
                    </button>
                </form>
            @endif
        </div>
    </div>
</main>
@endsection
