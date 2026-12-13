<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Guru &mdash; Theater Director</title>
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

    <!-- Main Container Card -->
    <div class="w-full max-w-5xl rounded-2xl overflow-hidden shadow-[0_25px_70px_rgba(0,0,0,0.85)] border border-slate-800/80 grid grid-cols-1 lg:grid-cols-12 bg-[#111927]">

        <!-- PANEL KIRI: Ilustrasi Panggung Teater Portal Guru -->
        <div class="lg:col-span-6 relative min-h-[420px] lg:min-h-[600px] bg-[#0b0e17] overflow-hidden flex flex-col justify-between p-8 md:p-10">

            <!-- Efek Cahaya Sorot (Spotlight) dari Atas -->
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -top-16 left-1/3 -translate-x-1/2 w-72 h-[480px] bg-gradient-to-b from-amber-200/20 via-amber-100/5 to-transparent rotate-[16deg] blur-xl"></div>
                <div class="absolute -top-12 right-12 w-64 h-[440px] bg-gradient-to-b from-amber-100/15 via-transparent to-transparent -rotate-[14deg] blur-xl"></div>
            </div>

            <!-- Tirai Merah Atas (Valance) -->
            <div class="pointer-events-none absolute top-0 inset-x-0 h-10 flex z-20">
                <div class="flex-1 bg-gradient-to-b from-[#6e1423] to-[#4a0b16] rounded-b-full shadow-lg border-b border-red-950/60"></div>
                <div class="flex-1 bg-gradient-to-b from-[#7a1627] to-[#4e0c17] rounded-b-full shadow-lg border-b border-red-950/60 -ml-2"></div>
                <div class="flex-1 bg-gradient-to-b from-[#6e1423] to-[#4a0b16] rounded-b-full shadow-lg border-b border-red-950/60 -ml-2"></div>
                <div class="flex-1 bg-gradient-to-b from-[#7a1627] to-[#4e0c17] rounded-b-full shadow-lg border-b border-red-950/60 -ml-2"></div>
            </div>

            <!-- Tirai Samping Kiri & Kanan -->
            <div class="pointer-events-none absolute top-0 bottom-11 left-0 w-7 md:w-9 bg-gradient-to-r from-[#590d1a] via-[#751424] to-[#3b0710] shadow-[6px_0_20px_rgba(0,0,0,0.7)] z-10"></div>
            <div class="pointer-events-none absolute top-0 bottom-11 right-0 w-7 md:w-9 bg-gradient-to-l from-[#590d1a] via-[#751424] to-[#3b0710] shadow-[-6px_0_20px_rgba(0,0,0,0.7)] z-10"></div>

            <!-- Header Brand Logo -->
            <div class="relative z-20 flex items-center gap-3.5 pt-4 pl-2">
                <div class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-400/40 flex items-center justify-center text-amber-400 shadow-inner">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5C4 4.67 4.67 4 5.5 4h13c.83 0 1.5.67 1.5 1.5v6.25c0 4.55-3.58 8.25-8 8.25s-8-3.7-8-8.25V5.5Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10h.01M15.5 10h.01M9 14.25c.85 1 1.9 1.5 3 1.5s2.15-.5 3-1.5"/>
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] tracking-[0.2em] uppercase text-amber-300/80 font-semibold">STEAM Education Game</p>
                    <h1 class="font-theater text-lg md:text-xl font-bold tracking-wider text-white">THEATER DIRECTOR</h1>
                </div>
            </div>

            <!-- Konten Utama Tengah Kiri -->
            <div class="relative z-20 my-auto py-8 px-3 md:px-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900/80 border border-amber-400/30 text-amber-300 text-xs font-medium mb-5 shadow">
                    <span>&#127891;</span>
                    <span>Portal Manajemen Guru</span>
                </div>

                <h2 class="font-theater text-xl md:text-2xl font-bold text-white leading-snug mb-3.5 uppercase tracking-wide">
                    Kelola Pembelajaran &amp; Pantau Progres Siswa
                </h2>

                <p class="text-xs md:text-sm text-slate-300/90 leading-relaxed mb-6">
                    Akses dashboard guru untuk memantau hasil simulasi 4 misi teater, meninjau jawaban refleksi siswa, serta mengelola materi pembelajaran.
                </p>

                <!-- Badges Fitur Guru -->
                <div class="flex flex-wrap gap-2.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900/85 border border-slate-700/80 text-xs font-medium text-slate-200">
                        <span class="text-amber-400">&#128202;</span> Monitoring Nilai
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900/85 border border-slate-700/80 text-xs font-medium text-slate-200">
                        <span class="text-amber-400">&#128221;</span> Tinjau Refleksi
                    </span>
                </div>
            </div>

            <!-- Lantai Panggung Kayu (Stage Floor) -->
            <div class="pointer-events-none absolute bottom-0 inset-x-0 h-11 bg-gradient-to-b from-[#8f6239] to-[#694525] border-t-2 border-[#b58354] z-20 grid grid-cols-8 divide-x divide-[#59391d]/60">
                <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
            </div>
        </div>

        <!-- PANEL KANAN: Form Login Guru -->
        <div class="lg:col-span-6 bg-[#131c2e] p-8 md:p-11 flex flex-col justify-between">

            <!-- Top Switcher Pill -->
            <div class="bg-[#0b111e] p-1.5 rounded-full grid grid-cols-2 border border-slate-800/90 mb-8">
                <a href="{{ route('siswa.login') }}"
                   class="py-2 px-4 rounded-full text-slate-400 hover:text-slate-200 font-medium text-xs md:text-sm text-center transition">
                    Login Siswa
                </a>
                <div class="py-2 px-4 rounded-full bg-gradient-to-r from-[#f6d365] to-[#e5b342] text-slate-950 font-semibold text-xs md:text-sm text-center shadow">
                    Portal Guru
                </div>
            </div>

            <!-- Form Section -->
            <div class="my-auto">
                <h2 class="font-theater text-xl md:text-2xl font-bold tracking-wide text-[#f2c95c] mb-2">
                    MASUK KE PORTAL GURU
                </h2>
                <p class="text-xs md:text-sm text-slate-400 mb-6 leading-relaxed">
                    Gunakan akun guru yang terdaftar untuk mengakses dashboard monitoring dan pengelolaan pembelajaran.
                </p>

                <!-- Alert Status (misal: setelah logout) -->
                @if (session('status'))
                    <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs md:text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Alert Error Autentikasi -->
                @if ($errors->any())
                    <div class="mb-5 px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs md:text-sm">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>&bull; {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('guru.login.submit') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Input Email/Username Guru -->
                    <div>
                        <label for="login" class="block text-xs font-semibold text-slate-200 mb-2">
                            Email/Username Guru
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z"/>
                                </svg>
                            </span>
                            <input
                                type="text"
                                id="login"
                                name="login"
                                value="{{ old('login') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Masukkan email atau username guru"
                                class="w-full pl-10 pr-4 py-3 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c] focus:ring-2 focus:ring-[#f2c95c]/20 transition"
                            >
                        </div>
                    </div>

                    <!-- Input Password Guru -->
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-200 mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                </svg>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password guru"
                                class="w-full pl-10 pr-11 py-3 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c] focus:ring-2 focus:ring-[#f2c95c]/20 transition"
                            >
                            <!-- Toggle Show/Hide Password -->
                            <button
                                type="button"
                                id="togglePassword"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-200 transition cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Checkbox Remember Me & Info Kendala -->
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center">
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                {{ old('remember') ? 'checked' : '' }}
                                class="w-4 h-4 rounded-full bg-[#1b263b] border-slate-600 text-[#f2c95c] focus:ring-[#f2c95c]/30 cursor-pointer"
                            >
                            <label for="remember" class="ml-2.5 text-xs text-slate-400 cursor-pointer select-none">
                                Ingat sesi login saya
                            </label>
                        </div>
                        <span class="text-[11px] text-slate-500">
                            Kendala akses? Hubungi Admin Sekolah
                        </span>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs md:text-sm tracking-wider uppercase shadow-[0_8px_25px_rgba(242,201,92,0.28)] transition flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <span>MASUK KE DASHBOARD GURU</span>
                        <span class="text-xs">&#9654;</span>
                    </button>
                </form>
            </div>

            <!-- Footer Note -->
            <div class="mt-8 pt-4 border-t border-slate-800/60 text-center">
                <p class="text-[11px] text-slate-500">
                    Sistem Evaluasi &amp; Pembelajaran Interaktif Teater Berbasis STEAM
                </p>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            this.classList.toggle('text-amber-400', isPassword);
        });
    </script>
</body>
</html>
