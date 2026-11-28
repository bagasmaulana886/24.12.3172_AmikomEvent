<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket {{ $transaction->order_id }} — AmikomEventHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: #F3F2EE;
            color: #14161D;
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
        @keyframes ticketReveal {
            from { opacity: 0; transform: translateY(18px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .anim-ticket {
            animation: ticketReveal 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @media print {
            body {
                background-color: #ffffff !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .anim-ticket {
                animation: none !important;
            }
            .ticket-shell {
                box-shadow: none !important;
                border: 1px solid #d6d3d1 !important;
                margin: 0 auto !important;
            }
        }
    </style>
</head>

<body class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-8">

    @php
        $eventDate = \Carbon\Carbon::parse($transaction->event->date);
        $ticketCode = 'TKT-' . sprintf('%09d', $transaction->id);
        $qrPayload = urlencode($transaction->order_id . ' | ' . $ticketCode);
    @endphp

    <div class="w-full max-w-md space-y-5 anim-ticket">
        <!-- Top Status Bar (hidden when printed) -->
        <div class="no-print flex items-center justify-between text-xs font-semibold text-stone-600">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 hover:text-stone-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Beranda
            </a>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-800">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                Tiket Aktif
            </span>
        </div>

        <!-- Printable E-Ticket Pass -->
        <article class="ticket-shell bg-white rounded-2xl border border-stone-200 shadow-lg overflow-hidden">
            <!-- Top Band -->
            <div class="bg-[#14161D] text-white px-6 py-5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-[#5B21B6] flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-extrabold tracking-tight">AmikomEventHub</p>
                        <p class="text-[10px] uppercase tracking-widest text-stone-400">Official E-Ticket</p>
                    </div>
                </div>
                <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded bg-white/10 text-stone-200">
                    1 &times; PASS
                </span>
            </div>

            <!-- Event Title Header -->
            <div class="px-6 py-6 bg-[#FAF9F6] border-b-2 border-dashed border-stone-200 relative">
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#5B21B6] mb-1">
                    {{ $transaction->event->category->name ?? 'Tiket Acara' }}
                </p>
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#14161D] leading-snug">
                    {{ $transaction->event->title }}
                </h1>

                <!-- Ticket Perforation Notches -->
                <div class="hidden sm:block absolute -left-3 -bottom-3 w-6 h-6 rounded-full bg-[#F3F2EE] border border-stone-200"></div>
                <div class="hidden sm:block absolute -right-3 -bottom-3 w-6 h-6 rounded-full bg-[#F3F2EE] border border-stone-200"></div>
            </div>

            <!-- Ticket Details Grid -->
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-2 gap-x-5 gap-y-4 text-sm">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Pemegang Tiket</p>
                        <p class="font-bold text-[#14161D] mt-0.5">{{ $transaction->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Jadwal Acara</p>
                        <p class="font-bold text-[#14161D] mt-0.5">{{ $eventDate->format('d M Y, H:i') }} WIB</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Order ID</p>
                        <p class="font-mono font-semibold text-[#14161D] mt-0.5 text-xs">{{ $transaction->order_id }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Lokasi</p>
                        <p class="font-bold text-[#14161D] mt-0.5">{{ $transaction->event->location }}</p>
                    </div>
                </div>

                <!-- QR Check-in Box -->
                <div class="bg-[#FAF9F6] border border-stone-200 rounded-xl p-5 flex flex-col items-center text-center">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-stone-500 mb-3">Scan QR saat Check-in</p>
                    <div class="bg-white p-3 rounded-xl border border-stone-200 shadow-xs">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ $qrPayload }}"
                             alt="QR Check-in {{ $ticketCode }}"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                             class="w-40 h-40 object-contain">
                        <!-- Offline SVG fallback -->
                        <svg style="display:none" class="w-40 h-40 text-[#14161D]" viewBox="0 0 21 21" fill="currentColor" shape-rendering="crispEdges">
                            <rect x="0" y="0" width="7" height="7" /><rect x="1" y="1" width="5" height="5" fill="#fff" /><rect x="2" y="2" width="3" height="3" />
                            <rect x="14" y="0" width="7" height="7" /><rect x="15" y="1" width="5" height="5" fill="#fff" /><rect x="16" y="2" width="3" height="3" />
                            <rect x="0" y="14" width="7" height="7" /><rect x="1" y="15" width="5" height="5" fill="#fff" /><rect x="2" y="16" width="3" height="3" />
                            <rect x="8" y="1" width="2" height="2" /><rect x="11" y="2" width="2" height="2" /><rect x="8" y="5" width="3" height="2" />
                            <rect x="1" y="9" width="3" height="2" /><rect x="6" y="8" width="2" height="3" /><rect x="10" y="9" width="3" height="2" />
                            <rect x="15" y="9" width="2" height="3" /><rect x="18" y="10" width="2" height="2" /><rect x="9" y="13" width="3" height="2" />
                            <rect x="13" y="14" width="2" height="3" /><rect x="17" y="14" width="3" height="2" /><rect x="9" y="17" width="2" height="3" />
                            <rect x="13" y="18" width="3" height="2" /><rect x="18" y="17" width="3" height="3" />
                        </svg>
                    </div>
                    <p class="mt-3 font-mono text-sm font-bold tracking-wider text-[#14161D]">{{ $ticketCode }}</p>
                </div>
            </div>
        </article>

        <!-- Action Buttons (hidden on print) -->
        <div class="no-print flex flex-col sm:flex-row gap-3">
            <button type="button" onclick="window.print()"
                class="flex-1 inline-flex items-center justify-center gap-2 py-3 px-5 bg-[#5B21B6] text-white rounded-xl font-bold text-sm hover:bg-[#4C1D95] active:scale-[0.98] transition-all shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak / Simpan PDF
            </button>
            <a href="{{ route('home') }}"
                class="inline-flex items-center justify-center py-3 px-5 bg-white border border-stone-200 text-stone-700 rounded-xl font-semibold text-sm hover:bg-stone-50 transition">
                Beranda
            </a>
        </div>
    </div>

</body>

</html>
