<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refleksi Pembelajaran — Di Balik Tirai</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-theater { font-family: 'Cinzel', Georgia, serif; }
        .font-sans-ui { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    </style>
</head>
<body class="font-sans-ui min-h-screen bg-[#080a0f] text-slate-100 flex flex-col md:flex-row selection:bg-amber-400 selection:text-slate-950">

    @php
        $isSubmitted = !is_null($existingReflection);
        $isGraded = !is_null($session->teacher_grade);
    @endphp

    <!-- SIDEBAR NAVIGASI KIRI (3 MENU UTAMA + LOGOUT) -->
    <aside class="w-full md:w-24 bg-[#0d1320] border-b md:border-b-0 md:border-r border-slate-800/80 flex md:flex-col items-center justify-between px-4 py-3 md:py-6 shrink-0 z-30">
        <a href="{{ route('siswa.dashboard') }}" class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-400/40 flex items-center justify-center text-amber-400 shadow-inner hover:bg-amber-500/20 transition" title="Dashboard">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5C4 4.67 4.67 4 5.5 4h13c.83 0 1.5.67 1.5 1.5v6.25c0 4.55-3.58 8.25-8 8.25s-8-3.7-8-8.25V5.5Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10h.01M15.5 10h.01M9 14.25c.85 1 1.9 1.5 3 1.5s2.15-.5 3-1.5"/>
            </svg>
        </a>

        <nav class="flex md:flex-col items-center gap-2 md:gap-5 md:my-auto">
            <a href="{{ route('siswa.dashboard') }}"
               class="flex flex-col items-center justify-center px-3 py-2 rounded-xl text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 text-[11px] text-center transition">
                <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('siswa.misi1') }}"
               class="flex flex-col items-center justify-center px-2.5 py-2 rounded-xl text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 text-[11px] text-center leading-tight transition">
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 0 1 0 .656l-5.603 3.113a.375.375 0 0 1-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112Z"/>
                </svg>
                <span>Misi 1–4</span>
            </a>

            <a href="{{ route('siswa.refleksi') }}"
               class="relative flex flex-col items-center justify-center px-2.5 py-2 rounded-xl bg-amber-400/10 text-[#f2c95c] font-semibold text-[11px] text-center leading-tight transition">
                <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span>Hasil &amp;<br class="hidden md:inline"> Refleksi</span>
            </a>
        </nav>

        <form action="{{ route('siswa.logout') }}" method="POST">
            @csrf
            <button type="submit"
                title="Keluar dari akun"
                class="flex flex-col items-center justify-center px-3 py-2 rounded-xl text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/30 text-[11px] font-medium transition cursor-pointer">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </aside>

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER BAR -->
        <header class="min-h-[80px] bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('siswa.dashboard') }}" class="font-theater text-lg md:text-xl font-bold tracking-wider text-[#f2c95c]">
                DI BALIK TIRAI
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('siswa.hasil') }}"
                   class="text-xs font-medium text-slate-300 hover:text-amber-300 transition flex items-center gap-1.5">
                    <span>←</span>
                    <span>Kembali ke Hasil Karya</span>
                </a>

                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#151e30] border border-amber-400/40 text-amber-300 font-bold text-xs">
                    <span>★</span>
                    <span>{{ $isGraded ? 'NILAI GURU: ' . $session->teacher_grade . ' / 100' : 'STATUS: MENUNGGU NILAI GURU' }}</span>
                </div>
            </div>
        </header>

        <!-- MAIN WORKSPACE REFLEKSI -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            @if (session('reflection_saved'))
                <div class="px-4 py-3.5 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-200 text-xs md:text-sm flex items-center gap-2.5">
                    <span>✓</span>
                    <span>{{ session('reflection_saved') }}</span>
                </div>
            @endif

            @if (session('info'))
                <div class="px-4 py-3.5 rounded-xl bg-amber-500/10 border border-amber-400/40 text-amber-200 text-xs md:text-sm flex items-center gap-2.5">
                    <span>ⓘ</span>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="px-4 py-3.5 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs md:text-sm">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- HEADER BANNER REFLEKSI PEMBELAJARAN -->
            <section class="rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-wrap items-center justify-between gap-4 shadow-xl">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#182236] border border-amber-400/30 text-amber-300 text-[11px] font-semibold mb-2.5">
                        <span>🎭</span> CATATAN PENYUTRADARAAN STEAM
                    </span>
                    <h1 class="font-theater text-xl md:text-2xl font-bold tracking-wide text-white">
                        REFLEKSI PEMBELAJARAN
                    </h1>
                    <p class="text-xs md:text-sm text-slate-400 mt-1">
                        Tuliskan sendiri alasan di balik setiap keputusan yang kamu rancang pada Misi 1 hingga Misi 4 untuk dikirimkan kepada guru.
                    </p>
                </div>

                <div class="px-4 py-2 rounded-xl bg-[#151e30] border border-slate-700/80 text-xs font-bold text-amber-300">
                    <span id="filledCountBadge">{{ $isSubmitted ? '4' : '0' }} / 4 Terisi</span>
                </div>
            </section>

            <!-- FORM 4 KARTU REFLEKSI (GRID 2x2) -->
            <form action="{{ route('siswa.refleksi.submit') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach ($reflectionCards as $card)
                        @php
                            $fieldName = $card['field'];
                            $val = old($fieldName, $card['saved_text'] ?? '');
                        @endphp
                        <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                            <div>
                                <!-- Baris Badge Misi, Tag STEAM & Badge Pilihan Siswa -->
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-full bg-amber-400/15 border border-amber-400/40 text-[#f2c95c] text-[10px] font-bold">
                                            {{ $card['badge_label'] }}
                                        </span>
                                        <span class="text-[11px] font-medium text-slate-400">
                                            {{ $card['steam_tag'] }}
                                        </span>
                                    </div>

                                    <span class="px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/35 text-emerald-300 text-[11px] font-semibold">
                                        {{ $card['choice_badge'] }} ✓
                                    </span>
                                </div>

                                <h2 class="font-theater text-sm md:text-base font-bold text-[#f2c95c] mb-2">
                                    {{ $card['title'] }}
                                </h2>

                                <p class="text-xs md:text-sm text-slate-200 leading-relaxed mb-4">
                                    {{ $card['question'] }}
                                </p>
                            </div>

                            <div>
                                <textarea name="{{ $fieldName }}"
                                          rows="4"
                                          maxlength="300"
                                          {{ $isSubmitted ? 'readonly' : 'required' }}
                                          placeholder="{{ $card['placeholder'] }}"
                                          class="reflection-textarea w-full rounded-xl bg-[#0b101b] border border-slate-800 focus:border-[#f2c95c] px-4 py-3 text-xs md:text-sm text-slate-100 placeholder-slate-500 focus:outline-none resize-none">{{ $val }}</textarea>

                                <div class="flex items-center justify-between text-[11px] text-slate-500 mt-2">
                                    <span>{{ $isSubmitted ? 'Terkirim ke guru' : 'Wajib diisi' }}</span>
                                    <span class="char-counter">{{ mb_strlen($val) }} / 300 karakter</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- BAR BAWAH SIMPAN & KIRIM REFLEKSI -->
                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 flex flex-wrap items-center justify-between gap-4 shadow-xl">
                    <div class="flex items-center gap-2 text-xs text-slate-400">
                        <span class="text-amber-400">💡</span>
                        <span>
                            {{ $isSubmitted
                                ? 'Refleksi penyutradaraanmu sudah tersimpan dan dapat ditinjau oleh guru.'
                                : 'Pastikan keempat kolom refleksi telah diisi dengan bahasamu sendiri sebelum dikirim ke guru.' }}
                        </span>
                    </div>

                    @if (!$isSubmitted)
                        <button type="submit"
                            class="px-6 py-3.5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs tracking-wider uppercase shadow-[0_8px_25px_rgba(242,201,92,0.28)] transition flex items-center gap-2 cursor-pointer">
                            <span>SIMPAN &amp; KIRIM REFLEKSI</span>
                            <span>✓</span>
                        </button>
                    @else
                        <a href="{{ route('siswa.dashboard') }}"
                           class="px-6 py-3.5 rounded-xl bg-emerald-500/20 border border-emerald-400/50 text-emerald-300 font-bold text-xs tracking-wider uppercase transition flex items-center gap-2">
                            <span>✓ REFLEKSI TERKIRIM — KEMBALI KE DASHBOARD</span>
                        </a>
                    @endif
                </div>
            </form>
        </main>
    </div>

    <script>
        const textareas = document.querySelectorAll('.reflection-textarea');
        const filledCountBadge = document.getElementById('filledCountBadge');

        function updateCounters() {
            let filled = 0;
            textareas.forEach(ta => {
                const len = ta.value.trim().length;
                if (len > 0) filled++;
                const counter = ta.parentElement.querySelector('.char-counter');
                if (counter) {
                    counter.textContent = `${ta.value.length} / 300 karakter`;
                }
            });
            filledCountBadge.textContent = `${filled} / 4 Terisi`;
        }

        textareas.forEach(ta => ta.addEventListener('input', updateCounters));
        updateCounters();
    </script>
</body>
</html>
