<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Panel Admin — AmikomEventHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: #F7F6F2;
            color: #14161D;
        }
        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(14px) scale(0.985); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .anim-entrance {
            animation: cardEntrance 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-delay {
            animation-delay: 90ms;
        }
        @media (prefers-reduced-motion: reduce) {
            .anim-entrance { animation: none !important; opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>

<body class="min-h-screen flex flex-col justify-center items-center px-4 py-12">

    <div class="w-full max-w-md space-y-6">
        <!-- Brand Header -->
        <div class="text-center space-y-2 anim-entrance">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                <span class="w-10 h-10 rounded-xl bg-[#5B21B6] text-white flex items-center justify-center shadow-sm group-hover:-rotate-3 transition-transform">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                    </svg>
                </span>
                <div class="text-left leading-none">
                    <span class="block text-xl font-extrabold tracking-tight text-[#14161D]">
                        Amikom<span class="text-[#5B21B6]">EventHub</span>
                    </span>
                    <span class="block text-[10px] font-semibold uppercase tracking-widest text-stone-500 mt-1">Bagas Maulana</span>
                </div>
            </a>
        </div>

        <!-- Login Card -->
        <div class="anim-entrance anim-delay bg-white rounded-2xl border border-stone-200 shadow-sm p-7 sm:p-9">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold tracking-tight text-[#14161D]">Masuk Panel Admin</h1>
                <p class="text-sm text-stone-500 mt-1">Gunakan kredensial administrator untuk mengelola event dan transaksi.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 p-4 text-rose-800">
                    <p class="text-sm font-bold">Autentikasi Gagal</p>
                    <ul class="mt-1.5 text-xs space-y-1 list-disc list-inside text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2" for="email">
                        Alamat Email
                    </label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        placeholder="admin@amikom.ac.id"
                        class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm font-medium text-[#14161D] placeholder:text-stone-400 focus:border-[#5B21B6] focus:outline-none focus:ring-2 focus:ring-[#EDE8FF] transition" />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2" for="password">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-stone-300 bg-white pl-4 pr-12 py-3 text-sm font-medium text-[#14161D] placeholder:text-stone-400 focus:border-[#5B21B6] focus:outline-none focus:ring-2 focus:ring-[#EDE8FF] transition" />
                        <button type="button" id="toggle-password" aria-label="Tampilkan kata sandi"
                            class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 text-stone-400 hover:text-stone-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-[#5B21B6] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#4C1D95] active:scale-[0.98] shadow-xs">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

        <p class="text-center anim-entrance anim-delay">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-[#14161D] transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Halaman Publik
            </a>
        </p>
    </div>

    <script>
        document.getElementById('toggle-password')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>

</html>
