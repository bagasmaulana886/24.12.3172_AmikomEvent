@extends('layouts.app')

@section('title', 'Pembayaran — ' . $transaction->event->title)

@section('content')
<main class="max-w-2xl mx-auto px-4 sm:px-6 py-12 lg:py-16">
    <!-- Step Indicator -->
    <div class="anim-fade-up flex justify-center mb-8">
        <ol class="flex items-center gap-2 text-xs font-semibold">
            <li class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="font-mono">1</span> Data Pemesan
            </li>
            <span class="text-stone-300">/</span>
            <li class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-600 text-white shadow-xs">
                <span class="font-mono">2</span> Pembayaran
            </li>
            <span class="text-stone-300">/</span>
            <li class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-stone-200 text-stone-500">
                <span class="font-mono">3</span> E-Ticket
            </li>
        </ol>
    </div>

    <div class="anim-scale-in anim-delay-1 bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
        <!-- Header -->
        <div class="px-6 sm:px-8 py-6 border-b border-stone-100 flex items-center justify-between gap-4">
            <div>
                <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-600">
                    <span class="relative flex h-2 w-2">
                        <span class="anim-pulse-dot absolute inline-flex h-full w-full rounded-full bg-brand-500"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-600"></span>
                    </span>
                    Menunggu Pembayaran
                </p>
                <h1 class="text-xl sm:text-2xl font-extrabold text-ink mt-1">Selesaikan Tagihan Anda</h1>
            </div>
            <div class="w-11 h-11 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Invoice Details -->
            <div class="rounded-xl bg-canvas border border-stone-200 p-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-stone-200/80">
                    <span class="text-xs font-semibold text-stone-500">Kode Pesanan</span>
                    <span class="font-mono text-xs font-bold px-2.5 py-1 rounded bg-white border border-stone-200 text-ink">
                        {{ $transaction->order_id }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div>
                        <p class="text-xs text-stone-500">Event</p>
                        <p class="font-bold text-ink mt-0.5">{{ $transaction->event->title }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-stone-500">Pemesan</p>
                        <p class="font-bold text-ink mt-0.5">{{ $transaction->customer_name }}</p>
                        <p class="text-xs text-stone-500">{{ $transaction->customer_email }}</p>
                    </div>
                </div>

                <div class="pt-3 border-t border-stone-200/80 flex items-baseline justify-between">
                    <span class="text-sm font-bold text-stone-700">Total Tagihan</span>
                    <span class="text-2xl sm:text-3xl font-extrabold text-brand-700 font-mono tabular-nums">
                        Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            @if(isset($mockMode) && $mockMode)
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm leading-relaxed">
                    <p class="font-bold mb-0.5">Mode Simulasi Pembayaran Aktif</p>
                    <p class="text-amber-800">Kunci Midtrans belum dikonfigurasi pada <code class="font-mono bg-amber-100 px-1 rounded">.env</code>. Klik tombol di bawah untuk mensimulasikan pembayaran berhasil.</p>
                </div>
            @endif

            <button id="pay-button" type="button"
                class="w-full py-3.5 px-6 bg-brand-600 text-white rounded-xl font-bold text-base hover:bg-brand-700 active:scale-[0.98] transition-all shadow-sm">
                {{ (isset($mockMode) && $mockMode) ? 'Simulasikan Pembayaran Berhasil' : 'Bayar Sekarang via Midtrans' }}
            </button>

            @if(app()->isLocal() || config('app.debug'))
                <div class="pt-4 border-t border-stone-100">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-3">Panel Pengujian Lokal (Debug Mode)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <form action="{{ route('checkout.forceSuccess', $transaction->order_id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full py-2.5 px-4 bg-emerald-600 text-white rounded-lg text-xs font-bold hover:bg-emerald-700 transition">
                                Tandai Lunas (POST)
                            </button>
                        </form>
                        <a href="{{ route('checkout.forceSuccess.get', $transaction->order_id) }}"
                            class="w-full py-2.5 px-4 bg-stone-800 text-white rounded-lg text-xs font-bold text-center hover:bg-stone-900 transition">
                            Tandai Lunas (Direct Link)
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection

@push('scripts')
@if(!isset($mockMode) || !$mockMode)
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <script type="text/javascript">
        document.getElementById('pay-button').addEventListener('click', function () {
            snap.pay('{{ $transaction->snap_token }}', {
                onSuccess: function () {
                    window.location.href = '{{ route('checkout.success', $transaction->order_id) }}';
                },
                onPending: function () {
                    window.location.href = '{{ route('checkout.success', $transaction->order_id) }}';
                },
                onError: function () {
                    alert('Pembayaran gagal diproses. Silakan coba kembali.');
                }
            });
        });
    </script>
@else
    <script type="text/javascript">
        document.getElementById('pay-button').addEventListener('click', function () {
            window.location.href = '{{ route('checkout.success', $transaction->order_id) }}';
        });
    </script>
@endif
@endpush
