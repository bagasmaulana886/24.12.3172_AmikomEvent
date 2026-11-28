@extends('layouts.admin')

@section('title', 'Manajemen Kategori — AmikomEventHub')
@section('page_title', 'Manajemen Kategori')

@section('content')
<div class="space-y-6">
    <!-- Header & Search -->
    <div class="anim-card flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Manajemen Kategori</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelompokkan event berdasarkan kategori untuk memudahkan pencarian pengunjung.</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <form action="{{ route('admin.categories.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..."
                    class="w-full sm:w-56 px-3.5 py-2 text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100">
                <button type="submit"
                    class="px-4 py-2 bg-slate-800 text-white text-xs sm:text-sm font-semibold rounded-xl hover:bg-slate-900 transition">
                    Cari
                </button>
            </form>
            <a href="{{ route('admin.categories.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-brand-600 text-white text-xs sm:text-sm font-bold rounded-xl hover:bg-brand-700 active:scale-[0.98] transition-all shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kategori
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="anim-card rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="anim-card rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-semibold text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    <!-- Table Card -->
    <div class="anim-card anim-d1 bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="px-6 py-3.5 w-16">No</th>
                        <th class="px-6 py-3.5">Nama Kategori</th>
                        <th class="px-6 py-3.5">Slug</th>
                        <th class="px-6 py-3.5">Jumlah Event</th>
                        <th class="px-6 py-3.5">Dibuat</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($categories as $index => $category)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-slate-500">
                                {{ $categories->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                {{ $category->name }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-mono text-xs px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $category->slug }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-100 tabular-nums">
                                    {{ $category->events_count }} Event
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($category->created_at)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-brand-600 hover:text-white transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                        onsubmit="return confirm('Anda yakin ingin menghapus kategori ini secara permanen?');">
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
                                Belum ada data kategori. <a href="{{ route('admin.categories.create') }}" class="text-brand-600 font-semibold hover:underline">Tambah kategori sekarang</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $categories->links() }}
    </div>
</div>
@endsection
