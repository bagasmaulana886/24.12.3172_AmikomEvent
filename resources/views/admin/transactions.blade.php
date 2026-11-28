@extends('layouts.admin')

@section('title', 'Laporan Transaksi — AmikomEventHub')
@section('page_title', 'Laporan Transaksi')

@section('content')
<div class="space-y-6">
    <div class="anim-card">
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Laporan Transaksi</h1>
        <p class="text-sm text-slate-500 mt-0.5">Pantau arus kas dan penjualan tiket Anda.</p>
    </div>

    <div class="anim-card anim-d1 bg-white rounded-2xl border border-slate-200/90 shadow-xs p-12 text-center">
        <p class="text-sm font-bold text-slate-700">Belum ada riwayat transaksi</p>
        <p class="text-xs text-slate-500 mt-1">Gunakan halaman laporan transaksi utama untuk memantau pesanan masuk.</p>
    </div>
</div>
@endsection
