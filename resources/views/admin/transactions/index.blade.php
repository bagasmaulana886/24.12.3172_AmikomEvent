@extends('layouts.admin')

@section('title', 'Laporan Transaksi — AmikomEventHub')
@section('page_title', 'Laporan Transaksi')

@section('content')
<div class="space-y-6">
    <div class="anim-card">
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Laporan Transaksi</h1>
        <p class="text-sm text-slate-500 mt-0.5">Pantau arus kas masuk, status pembayaran Midtrans, dan riwayat pembelian tiket.</p>
    </div>

    <div class="anim-card anim-d1 bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="px-6 py-3.5">Order ID</th>
                        <th class="px-6 py-3.5">Detail Pembeli</th>
                        <th class="px-6 py-3.5">Event</th>
                        <th class="px-6 py-3.5">Waktu Transaksi</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Total Tagihan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($transactions as $trx)
                        @php
                            $status = strtolower($trx->status);
                            $isSuccess = in_array($status, ['settlement', 'success', 'capture']);
                            $isPending = $status === 'pending';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono font-bold px-2.5 py-1 rounded-md text-xs {{ $isPending ? 'bg-slate-100 text-slate-600' : 'bg-brand-50 text-brand-700' }}">
                                    {{ $trx->order_id }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $trx->customer_name }}</p>
                                <p class="text-xs text-slate-500">{{ $trx->customer_email }} &middot; {{ $trx->customer_phone }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">{{ $trx->event->title ?? 'Event tidak ditemukan' }}</p>
                                <p class="text-xs text-slate-500">{{ $trx->event->category->name ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y, H:i') }} WIB
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($isSuccess)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ ucfirst($trx->status) }}
                                    </span>
                                @elseif($isPending)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        {{ ucfirst($trx->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right font-mono font-bold text-slate-900 whitespace-nowrap tabular-nums">
                                Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Belum ada riwayat transaksi</p>
                                <p class="text-xs text-slate-500 mt-1">Transaksi pembelian tiket dari halaman publik akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(method_exists($transactions, 'links'))
        <div>
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection
