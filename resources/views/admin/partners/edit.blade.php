@extends('layouts.admin')

@section('title', 'Edit Partner — AmikomEventHub')
@section('page_title', 'Edit Data Partner')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.partners.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-900 transition mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar Partner
        </a>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Edit Data Partner</h1>
        <p class="text-sm text-slate-500 mt-0.5">Perbarui nama atau tautan logo partner.</p>
    </div>

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-rose-800">
            <ul class="list-disc list-inside text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.partners.update', $partner->id) }}" method="POST"
        class="anim-card anim-d1 bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Partner</label>
            <input type="text" name="name" id="name" value="{{ old('name', $partner->name) }}"
                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('name') border-rose-500 @enderror" required>
            @error('name')
                <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="logo_url" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">URL Logo</label>
            <input type="text" name="logo_url" id="logo_url" value="{{ old('logo_url', $partner->logo_url) }}"
                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-mono focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('logo_url') border-rose-500 @enderror" required>
            @error('logo_url')
                <p class="text-rose-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Pratinjau Logo</p>
            <img id="logo-preview" src="{{ $partner->logo_url }}" alt="{{ $partner->name }}"
                class="w-20 h-20 object-cover rounded-xl border border-slate-200 bg-slate-50">
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.partners.index') }}"
                class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit"
                class="px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-brand-600 text-white hover:bg-brand-700 transition shadow-xs">
                Perbarui Partner
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('logo_url')?.addEventListener('input', function (e) {
        const preview = document.getElementById('logo-preview');
        if (preview && e.target.value.trim()) {
            preview.src = e.target.value.trim();
        }
    });
</script>
@endpush
