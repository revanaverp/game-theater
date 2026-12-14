<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Siswa &mdash; Di Balik Tirai</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-theater { font-family: 'Cinzel', Georgia, serif; }
        .font-sans-ui { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    </style>
</head>
<body class="font-sans-ui min-h-screen bg-[#080a0f] text-slate-100 flex items-center justify-center p-4 md:p-8 selection:bg-amber-400 selection:text-slate-950">

    <div class="w-full max-w-5xl rounded-2xl overflow-hidden shadow-[0_25px_70px_rgba(0,0,0,0.85)] border border-slate-800/80 grid grid-cols-1 lg:grid-cols-12 bg-[#111927]">

        <!-- PANEL KIRI: Ilustrasi Panggung Teater -->
        <div class="lg:col-span-5 relative min-h-[380px] lg:min-h-[640px] bg-[#0b0e17] overflow-hidden flex flex-col justify-between p-8 md:p-9">

            <!-- Efek Cahaya Sorot -->
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -top-16 left-1/3 -translate-x-1/2 w-72 h-[480px] bg-gradient-to-b from-amber-200/20 via-amber-100/5 to-transparent rotate-[16deg] blur-xl"></div>
                <div class="absolute -top-12 right-10 w-64 h-[440px] bg-gradient-to-b from-amber-100/15 via-transparent to-transparent -rotate-[14deg] blur-xl"></div>
            </div>

            <!-- Tirai Merah Atas -->
            <div class="pointer-events-none absolute top-0 inset-x-0 h-10 flex z-20">
                <div class="flex-1 bg-gradient-to-b from-[#6e1423] to-[#4a0b16] rounded-b-full shadow-lg border-b border-red-950/60"></div>
                <div class="flex-1 bg-gradient-to-b from-[#7a1627] to-[#4e0c17] rounded-b-full shadow-lg border-b border-red-950/60 -ml-2"></div>
                <div class="flex-1 bg-gradient-to-b from-[#6e1423] to-[#4a0b16] rounded-b-full shadow-lg border-b border-red-950/60 -ml-2"></div>
                <div class="flex-1 bg-gradient-to-b from-[#7a1627] to-[#4e0c17] rounded-b-full shadow-lg border-b border-red-950/60 -ml-2"></div>
            </div>

            <!-- Tirai Samping -->
            <div class="pointer-events-none absolute top-0 bottom-11 left-0 w-7 bg-gradient-to-r from-[#590d1a] via-[#751424] to-[#3b0710] z-10"></div>
            <div class="pointer-events-none absolute top-0 bottom-11 right-0 w-7 bg-gradient-to-l from-[#590d1a] via-[#751424] to-[#3b0710] z-10"></div>

            <!-- Brand Logo -->
            <div class="relative z-20 flex items-center gap-3 pt-4 pl-2">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-400/40 flex items-center justify-center text-amber-400">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5C4 4.67 4.67 4 5.5 4h13c.83 0 1.5.67 1.5 1.5v6.25c0 4.55-3.58 8.25-8 8.25s-8-3.7-8-8.25V5.5Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10h.01M15.5 10h.01M9 14.25c.85 1 1.9 1.5 3 1.5s2.15-.5 3-1.5"/>
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] tracking-[0.2em] uppercase text-amber-300/80 font-semibold">STEAM Education Game</p>
                    <h1 class="font-theater text-base md:text-lg font-bold tracking-wider text-white">Di Balik Tirai</h1>
                </div>
            </div>

            <!-- Narasi Pendaftaran -->
            <div class="relative z-20 my-auto py-6 px-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900/80 border border-amber-400/30 text-amber-300 text-xs font-medium mb-4">
                    <span>Registrasi Sutradara Baru</span>
                </div>

                <h2 class="text-xl md:text-2xl font-bold text-white leading-snug mb-3">
                    Mulai Perjalanan Kreatifmu di Panggung Teater
                </h2>

                <p class="text-xs md:text-sm text-slate-300/90 leading-relaxed mb-5">
                    Buat akun siswa untuk menyimpan rancangan panggung, progres 4 misi STEAM, nilai dari guru, serta catatan refleksimu.
                </p>

                <div class="space-y-2 text-xs text-slate-300">
                    <div class="flex items-center gap-2">
                        <span class="text-[#f2c95c]">&check;</span>
                        <span>Simulasi interaktif tata set &amp; pencahayaan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[#f2c95c]">&check;</span>
                        <span>Riwayat karya &amp; evaluasi langsung dari guru</span>
                    </div>
                </div>
            </div>

            <!-- Lantai Kayu -->
            <div class="pointer-events-none absolute bottom-0 inset-x-0 h-11 bg-gradient-to-b from-[#8f6239] to-[#694525] border-t-2 border-[#b58354] z-20 grid grid-cols-8 divide-x divide-[#59391d]/60">
                <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
            </div>
        </div>

        <!-- PANEL KANAN: Form Register Siswa -->
        <div class="lg:col-span-7 bg-[#131c2e] p-7 md:p-10 flex flex-col justify-between">

            <!-- Switcher Pill Login / Daftar -->
            <div class="bg-[#0b111e] p-1.5 rounded-full grid grid-cols-2 border border-slate-800/90 mb-6">
                <a href="{{ route('siswa.login') }}"
                   class="py-2 px-4 rounded-full text-slate-300 hover:text-white font-medium text-xs md:text-sm text-center transition">
                    Login Siswa
                </a>
                <div class="py-2 px-4 rounded-full bg-gradient-to-r from-[#f6d365] to-[#e5b342] text-slate-950 font-semibold text-xs md:text-sm text-center shadow">
                    Daftar Akun
                </div>
            </div>

            <div class="my-auto">
                <h2 class="font-theater text-xl md:text-2xl font-bold tracking-wide text-[#f2c95c] mb-1.5">
                    DAFTAR SUTRADARA BARU
                </h2>
                <p class="text-xs md:text-sm text-slate-400 mb-5">
                    Lengkapi data dirimu untuk membuat akun siswa Di Balik Tirai.
                </p>

                @if ($errors->any())
                    <div class="mb-4 px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>&bull; {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('siswa.register.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Lengkap -->
                        <div>
                            <label for="name" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                Nama Lengkap <span class="text-rose-400">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                placeholder="Contoh: Raka Pratama"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c] focus:ring-2 focus:ring-[#f2c95c]/20 transition"
                            >
                        </div>

                        <!-- Kelas -->
                        <div>
                            <label for="kelas" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                Kelas
                            </label>
                            <input
                                type="text"
                                id="kelas"
                                name="kelas"
                                value="{{ old('kelas') }}"
                                placeholder="Contoh: VIII-A / X IPA 1"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c] focus:ring-2 focus:ring-[#f2c95c]/20 transition"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                Username <span class="text-rose-400">*</span>
                            </label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                required
                                autocomplete="username"
                                placeholder="Contoh: raka_01"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c] focus:ring-2 focus:ring-[#f2c95c]/20 transition"
                            >
                        </div>

                        <!-- Email (Opsional) -->
                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                Email <span class="text-slate-500 font-normal">(Opsional)</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                placeholder="nama@email.com"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c] focus:ring-2 focus:ring-[#f2c95c]/20 transition"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                Password <span class="text-rose-400">*</span>
                            </label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Minimal 6 karakter"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c] focus:ring-2 focus:ring-[#f2c95c]/20 transition"
                            >
                        </div>

                        <!-- Konfirmasi Password -->
                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                Ulangi Password <span class="text-rose-400">*</span>
                            </label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Ketik ulang password"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c] focus:ring-2 focus:ring-[#f2c95c]/20 transition"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs md:text-sm tracking-wider uppercase shadow-[0_8px_25px_rgba(242,201,92,0.28)] transition flex items-center justify-center gap-2 cursor-pointer mt-2"
                    >
                        <span>DAFTAR &amp; MASUK KE PANGGUNG</span>
                        <span class="text-xs">&#9654;</span>
                    </button>
                </form>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-800/60 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
                <span>Sudah punya akun siswa?</span>
                <a href="{{ route('siswa.login') }}" class="text-[#f2c95c] hover:underline font-semibold">
                    Masuk di sini &rarr;
                </a>
            </div>
        </div>
    </div>

</body>
</html>
