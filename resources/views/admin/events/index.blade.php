@extends('layouts.admin')

@section('title', 'Kelola Event — AmikomEventHub')
@section('page_title', 'Manajemen Event')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="anim-card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Manajemen Event</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola daftar acara, kuota tiket, harga, dan poster publikasi.</p>
        </div>
        <a href="{{ route('admin.events.create') }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-brand-600 text-white text-xs sm:text-sm font-bold rounded-xl hover:bg-brand-700 active:scale-[0.98] transition-all shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Event
        </a>
    </div>

    @if(session('success'))
        <div class="anim-card rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table Card -->
    <div class="anim-card anim-d1 bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="px-6 py-3.5">Event</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Jadwal &amp; Lokasi</th>
                        <th class="px-6 py-3.5">Harga</th>
                        <th class="px-6 py-3.5">Stok</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($events as $event)
                        @php
                            $posterUrl = ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                                ? asset('storage/' . $event->poster_path)
                                : asset('assets/concert.png');
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ $posterUrl }}" alt="{{ $event->title }}"
                                        class="w-12 h-14 object-cover rounded-lg border border-slate-200 shrink-0 bg-slate-100">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 line-clamp-1">{{ $event->title }}</p>
                                        <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $event->location }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-100">
                                    {{ $event->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-slate-600">
                                {{ \Carbon\Carbon::parse($event->date)->format('d M Y, H:i') }} WIB
                            </td>
                            <td class="px-6 py-4 font-mono font-bold text-slate-900 whitespace-nowrap tabular-nums">
                                {{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono font-semibold tabular-nums {{ $event->stock <= 10 ? 'text-amber-700' : 'text-slate-700' }}">
                                    {{ $event->stock }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.events.edit', $event->id) }}"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-brand-600 hover:text-white transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST"
                                        onsubmit="return confirm('Anda yakin ingin menghapus event ini secara permanen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-600 hover:text-white transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                                Belum ada data event. <a href="{{ route('admin.events.create') }}" class="text-brand-600 font-semibold hover:underline">Tambah event pertama</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $events->links() }}
    </div>
</div>
@endsection
