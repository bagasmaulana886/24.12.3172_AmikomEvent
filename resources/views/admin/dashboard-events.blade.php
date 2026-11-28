<div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Event Terbaru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar acara yang baru ditambahkan atau diperbarui.</p>
        </div>
        <a href="{{ route('admin.events.index') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline">
            Kelola Semua &rarr;
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-200/80">
                <tr>
                    <th class="px-6 py-3.5">Judul Event</th>
                    <th class="px-6 py-3.5">Kategori</th>
                    <th class="px-6 py-3.5">Jadwal</th>
                    <th class="px-6 py-3.5">Harga</th>
                    <th class="px-6 py-3.5 text-right">Sisa Stok</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($recentEvents as $event)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-800">{{ $event->title }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-100">
                                {{ $event->category->name ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($event->date)->format('d M Y, H:i') }} WIB
                        </td>
                        <td class="px-6 py-4 font-mono font-bold text-slate-800 tabular-nums whitespace-nowrap">
                            Rp {{ number_format($event->price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 font-mono font-semibold text-slate-700 text-right tabular-nums">
                            {{ $event->stock }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                            Belum ada event terbaru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
