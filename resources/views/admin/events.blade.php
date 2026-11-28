@extends('layouts.admin')

@section('title', 'Kelola Event — AmikomEventHub')
@section('page_title', 'Kelola Event')

@section('content')
<div class="space-y-6">
    <div class="anim-card flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Kelola Event</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola daftar acara Anda melalui halaman manajemen event.</p>
        </div>
        <a href="{{ route('admin.events.index') }}"
            class="px-4 py-2.5 bg-brand-600 text-white text-xs sm:text-sm font-bold rounded-xl hover:bg-brand-700 transition">
            Buka Manajemen Event
        </a>
    </div>
</div>
@endsection
