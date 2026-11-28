@extends('layouts.admin')

@section('title', 'Edit Event — AmikomEventHub')
@section('page_title', 'Edit Event')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-900 transition mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar Event
        </a>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Edit Data Event</h1>
        <p class="text-sm text-slate-500 mt-0.5">Perbarui jadwal, kuota, harga tiket, atau poster untuk <strong>{{ $event->title }}</strong>.</p>
    </div>

    <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data"
        class="anim-card anim-d1 bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Judul Event</label>
            <input id="title" type="text" name="title" value="{{ old('title', $event->title) }}"
                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('title') border-rose-500 @enderror" required>
            @error('title')
                <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Kategori Event</label>
                <select id="category_id" name="category_id"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium bg-white focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('category_id') border-rose-500 @enderror" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Lokasi / Gedung</label>
                <input id="location" type="text" name="location" value="{{ old('location', $event->location) }}"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('location') border-rose-500 @enderror" required>
                @error('location')
                    <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Deskripsi Event</label>
            <textarea id="description" name="description" rows="4"
                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('description') border-rose-500 @enderror" required>{{ old('description', $event->description) }}</textarea>
            @error('description')
                <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Tanggal &amp; Waktu</label>
                <input id="date" type="datetime-local" name="date"
                    value="{{ old('date', \Carbon\Carbon::parse($event->date)->format('Y-m-d\TH:i')) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('date') border-rose-500 @enderror" required>
                @error('date')
                    <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="price" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Harga Tiket (Rp)</label>
                <input id="price" type="number" name="price" min="0" value="{{ old('price', $event->price) }}"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-mono font-medium focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('price') border-rose-500 @enderror" required>
                @error('price')
                    <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="stock" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Kapasitas Stok</label>
                <input id="stock" type="number" name="stock" min="1" value="{{ old('stock', $event->stock) }}"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-mono font-medium focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('stock') border-rose-500 @enderror" required>
                @error('stock')
                    <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="poster" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Poster Event</label>
            <input id="poster" type="file" name="poster" accept="image/*"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-600 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 @error('poster') border-rose-500 @enderror">
            <p class="text-slate-400 text-xs mt-1.5">Unggah file baru jika ingin mengganti poster saat ini. Maksimal 2MB.</p>
            @error('poster')
                <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
            @enderror

            @if($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                <div class="mt-3">
                    <p class="text-xs font-semibold text-slate-500 mb-1.5">Poster Saat Ini:</p>
                    <img id="poster-preview" src="{{ asset('storage/' . $event->poster_path) }}" alt="{{ $event->title }}"
                        class="w-40 h-28 object-cover rounded-xl border border-slate-200">
                </div>
            @endif
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.events.index') }}"
                class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit"
                class="px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-brand-600 text-white hover:bg-brand-700 transition shadow-xs">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('poster')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        const img = document.getElementById('poster-preview');
        if (file && img) {
            img.src = URL.createObjectURL(file);
        }
    });
</script>
@endpush
