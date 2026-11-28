@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan — AmikomEventHub')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
    <div class="space-y-8">
        <!-- Page Intro & Quick Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Ringkasan Operasional</h1>
                <p class="text-sm text-slate-500 mt-0.5">Selamat datang, <strong class="text-slate-700">{{ auth()->user()->name ?? 'Bagas Maulana' }}</strong>. Pantau penjualan tiket, jadwal event aktif, dan transaksi masuk.</p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.events.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-600 text-white text-xs sm:text-sm font-bold rounded-xl hover:bg-brand-700 active:scale-[0.98] transition-all shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Event Baru
                </a>
            </div>
        </div>

        <!-- KPI Summary Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="anim-card anim-d1 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pendapatan</span>
                    <span class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 font-mono tabular-nums">
                    Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-400 mt-1">Akumulasi transaksi sukses</p>
            </div>

            <div class="anim-card anim-d2 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Tiket Terjual</span>
                    <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 font-mono tabular-nums" data-count="{{ $ticketsSold ?? 0 }}">
                    {{ number_format($ticketsSold ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-400 mt-1">Total tiket terkonfirmasi</p>
            </div>

            <div class="anim-card anim-d3 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Event Aktif</span>
                    <span class="w-9 h-9 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 font-mono tabular-nums" data-count="{{ $activeEvents ?? 0 }}">
                    {{ $activeEvents ?? 0 }}
                </p>
                <p class="text-xs text-slate-400 mt-1">Jadwal mendatang</p>
            </div>

            <div class="anim-card anim-d4 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pesanan Pending</span>
                    <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 font-mono tabular-nums" data-count="{{ $pendingOrders ?? 0 }}">
                    {{ $pendingOrders ?? 0 }}
                </p>
                <p class="text-xs text-slate-400 mt-1">Menunggu penyelesaian bayar</p>
            </div>
        </div>

        <!-- Recent Events Table -->
        <div class="anim-card anim-d2">
            @include('admin.dashboard-events')
        </div>

        <!-- Recent Transactions Table -->
        <div class="anim-card anim-d3 bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Transaksi Terakhir</h2>
                    <p class="text-xs text-slate-500 mt-0.5">5 pesanan terbaru yang tercatat di sistem.</p>
                </div>
                <a href="{{ route('admin.transactions.index') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="px-6 py-3.5">Order &amp; Tanggal</th>
                            <th class="px-6 py-3.5">Pembeli</th>
                            <th class="px-6 py-3.5">Event</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($recentTransactions as $trx)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono text-xs font-bold text-slate-800">{{ $trx->order_id }}</span>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-800 truncate max-w-[180px]">{{ $trx->customer_name }}</p>
                                    <p class="text-xs text-slate-500 truncate max-w-[180px]">{{ $trx->customer_email }}</p>
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-700 max-w-[220px] truncate">
                                    {{ $trx->event->title ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($trx->status === 'settlement' || $trx->status === 'success')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Success
                                        </span>
                                    @elseif($trx->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            {{ ucfirst($trx->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-mono font-bold text-slate-900 whitespace-nowrap text-right tabular-nums">
                                    Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                    Belum ada riwayat transaksi tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
