@extends('layouts.admin')

@section('title', 'Manajemen Partner — AmikomEventHub')
@section('page_title', 'Manajemen Partner')

@section('content')
<div class="space-y-6">
    <!-- Header & Search -->
    <div class="anim-card flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Manajemen Partner</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola daftar mitra dan sponsor pendukung acara yang tampil di halaman utama.</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <form action="{{ route('admin.partners.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari partner..."
                    class="w-full sm:w-56 px-3.5 py-2 text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100">
                <button type="submit"
                    class="px-4 py-2 bg-slate-800 text-white text-xs sm:text-sm font-semibold rounded-xl hover:bg-slate-900 transition">
                    Cari
                </button>
            </form>
            <a href="{{ route('admin.partners.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-brand-600 text-white text-xs sm:text-sm font-bold rounded-xl hover:bg-brand-700 active:scale-[0.98] transition-all shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Partner
            </a>
        </div>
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
                        <th class="px-6 py-3.5">Logo</th>
                        <th class="px-6 py-3.5">Nama Partner</th>
                        <th class="px-6 py-3.5">URL Logo</th>
                        <th class="px-6 py-3.5">Tanggal Dibuat</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($partners as $partner)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4">
                                <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}"
                                    class="w-11 h-11 object-cover rounded-lg border border-slate-200 bg-slate-50">
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $partner->name }}</td>
                            <td class="px-6 py-4 text-slate-500 text-xs font-mono max-w-[260px] truncate" title="{{ $partner->logo_url }}">
                                {{ $partner->logo_url }}
                            </td>
                            <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($partner->created_at)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.partners.edit', $partner->id) }}"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-brand-600 hover:text-white transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST"
                                        onsubmit="return confirm('Anda yakin ingin menghapus data partner ini secara permanen?');">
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
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                                Belum ada data partner. <a href="{{ route('admin.partners.create') }}" class="text-brand-600 font-semibold hover:underline">Tambah partner sekarang</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $partners->links() }}
    </div>
</div>
@endsection
