<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa &mdash; Theater Director</title>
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

    @include('siswa.partials.sidebar', ['activeMenu' => 'dashboard'])

    <!-- KONTEN UTAMA KANAN -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER BAR -->
        <header class="h-auto md:h-20 bg-[#0b101b]/90 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <h1 class="font-theater text-lg md:text-xl font-bold tracking-wider text-[#f2c95c]">
                THEATER DIRECTOR
            </h1>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Badge Nama Siswa Login -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gradient-to-r from-[#f6d365] to-[#e2af3b] text-slate-950 font-bold text-xs shadow">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                    </svg>
                    <span>SUTRADARA: {{ strtoupper($user->name) }}</span>
                </div>

                <!-- Badge Skor Dinamis -->
                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#151e30] border border-amber-400/40 text-amber-300 font-semibold text-xs">
                    <span class="text-amber-400">&#9733;</span>
                    <span>SKOR: {{ number_format($latestScore) }} pts</span>
                </div>
            </div>
        </header>

        <!-- GRID DASHBOARD 2x2 -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Alert Peringatan/Status jika ada -->
            @if ($errors->any())
                <div class="lg:col-span-12 px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs md:text-sm">
                    @foreach ($errors->all() as $error)
                        <p>&#9888; {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- KARTU 1 (Kiri Atas): SELAMAT DATANG KEMBALI, MULAI & MULAI ULANG PERMAINAN -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <h2 class="text-sm font-bold tracking-wider uppercase text-[#f2c95c] mb-4">
                        SELAMAT DATANG KEMBALI, {{ strtoupper($user->name) }}!
                    </h2>

                    <!-- Miniatur Panggung Teater -->
                    <div class="relative rounded-xl bg-[#0a0d16] border border-slate-800 overflow-hidden mb-5">
                        <!-- Tirai Merah Atas -->
                        <div class="h-6 flex">
                            <div class="flex-1 bg-gradient-to-b from-[#7a1627] to-[#4e0c17] rounded-b-full"></div>
                            <div class="flex-1 bg-gradient-to-b from-[#6e1423] to-[#4a0b16] rounded-b-full -ml-1"></div>
                            <div class="flex-1 bg-gradient-to-b from-[#7a1627] to-[#4e0c17] rounded-b-full -ml-1"></div>
                            <div class="flex-1 bg-gradient-to-b from-[#6e1423] to-[#4a0b16] rounded-b-full -ml-1"></div>
                            <div class="flex-1 bg-gradient-to-b from-[#7a1627] to-[#4e0c17] rounded-b-full -ml-1"></div>
                        </div>

                        <!-- Tirai Kiri & Kanan -->
                        <div class="pointer-events-none absolute top-0 bottom-5 left-0 w-4 bg-gradient-to-r from-[#691120] to-[#3b0710]"></div>
                        <div class="pointer-events-none absolute top-0 bottom-5 right-0 w-4 bg-gradient-to-l from-[#691120] to-[#3b0710]"></div>

                        <!-- Isi Panggung Mini -->
                        <div class="px-7 py-5 grid grid-cols-1 sm:grid-cols-12 gap-4 items-center">
                            <p class="sm:col-span-6 text-xs md:text-sm text-slate-300 leading-relaxed">
                                Melangkahlah ke bawah sorotan lampu! Siap menyutradarai pertunjukan teater berikutnya dan menyelesaikan tantangan STEAM?
                            </p>
                            <!-- Layar Simulasi Mini -->
                            <div class="sm:col-span-6 h-28 rounded-lg bg-[#0e1422] border border-slate-700/80 relative overflow-hidden flex items-center justify-center">
                                <div class="absolute -top-6 left-1/2 -translate-x-1/2 w-28 h-28 bg-gradient-to-b from-amber-300/20 to-transparent rotate-12 blur-md"></div>
                                <div class="text-center z-10">
                                    <span class="text-2xl block mb-1">&#127917;</span>
                                    <span class="text-[10px] tracking-widest uppercase text-amber-300/80 font-semibold">
                                        {{ $currentSession ? 'Sesi #' . $currentSession->session_number : 'Siap Tampil' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Lantai Panggung Kayu -->
                        <div class="h-5 bg-gradient-to-b from-[#8f6239] to-[#694525] border-t border-[#b58354] grid grid-cols-8 divide-x divide-[#59391d]/60">
                            <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Utama: Mulai/Lanjutkan Permainan & Mulai Ulang (Reset Sesi) -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <form action="{{ route('siswa.game.start') }}" method="POST" class="sm:col-span-7">
                        @csrf
                        <button type="submit"
                            class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs tracking-wider uppercase shadow-[0_8px_25px_rgba(242,201,92,0.25)] transition flex items-center justify-center gap-2 cursor-pointer">
                            <span>{{ ($currentSession && $currentSession->status === 'in_progress') ? 'LANJUTKAN PERMAINAN' : 'MULAI PERMAINAN' }}</span>
                            <span class="text-xs">&#9654;</span>
                        </button>
                    </form>

                    <form action="{{ route('siswa.game.start') }}" method="POST" class="sm:col-span-5"
                          onsubmit="return confirm('Mulai ulang permainan dari Misi 1 sebagai sesi baru?');">
                        @csrf
                        <input type="hidden" name="restart" value="1">
                        <button type="submit"
                            class="w-full py-3.5 px-4 rounded-xl bg-[#182236] hover:bg-slate-800 border border-slate-700 hover:border-amber-400/50 text-slate-200 font-semibold text-xs tracking-wider uppercase transition flex items-center justify-center gap-1.5 cursor-pointer">
                            <span>&#8634;</span>
                            <span>Mulai Ulang</span>
                        </button>
                    </form>
                </div>
            </section>

            <!-- KARTU 2 (Kanan Atas): PROGRES MISI PERTUNJUKAN -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold tracking-wider uppercase text-[#f2c95c]">
                        PROGRES MISI PERTUNJUKAN
                    </h2>
                    <span class="text-xs font-semibold text-slate-300">
                        {{ $completedCount }} / {{ $totalMissions }} Selesai
                    </span>
                </div>

                <!-- Grid 4 Kartu Misi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 my-auto">
                    @foreach ($missions as $mission)
                        @php
                            $isCompleted = $mission['status'] === 'completed';
                            $isInProgress = $mission['status'] === 'in_progress';
                            $isLocked = $mission['status'] === 'locked';
                        @endphp

                        <div class="rounded-xl p-4 border transition flex flex-col justify-between min-h-[112px]
                            {{ $isCompleted ? 'bg-[#152033] border-slate-700/80' : '' }}
                            {{ $isInProgress ? 'bg-[#182236] border-[#f2c95c] shadow-[0_0_20px_rgba(242,201,92,0.12)]' : '' }}
                            {{ $isLocked ? 'bg-[#111826]/70 border-slate-800/80 opacity-65' : '' }}">

                            <!-- Baris Status Atas -->
                            <div class="flex items-center justify-between mb-3">
                                @if ($isCompleted)
                                    <span class="text-[11px] font-bold tracking-wider uppercase text-emerald-400">SELESAI</span>
                                    <span class="w-5 h-5 rounded-full bg-emerald-400/20 text-emerald-400 flex items-center justify-center text-xs">&#10003;</span>
                                @elseif ($isInProgress)
                                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#f2c95c]">SEDANG BERJALAN</span>
                                    <span class="w-5 h-5 rounded-full bg-amber-400/20 text-[#f2c95c] flex items-center justify-center text-xs">&#9673;</span>
                                @else
                                    <span class="text-[11px] font-bold tracking-wider uppercase text-slate-500">TERKUNCI</span>
                                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                    </svg>
                                @endif
                            </div>

                            <!-- Nama & Ikon Misi -->
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-900/90 border border-slate-700/70 flex items-center justify-center text-sm shrink-0">
                                    @if ($mission['number'] === 1)
                                        <span>&#128208;</span>
                                    @elseif ($mission['number'] === 2)
                                        <span>&#129485;</span>
                                    @elseif ($mission['number'] === 3)
                                        <span>&#128294;</span>
                                    @else
                                        <span>&#127912;</span>
                                    @endif
                                </div>
                                <span class="text-xs md:text-sm font-semibold {{ $isLocked ? 'text-slate-400' : 'text-white' }}">
                                    {{ $mission['title'] }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- KARTU 3 (Kiri Bawah): PANDUAN PEMBELAJARAN STEAM -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <h2 class="text-sm font-bold tracking-wider uppercase text-[#f2c95c] mb-4">
                        PANDUAN PEMBELAJARAN STEAM
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- Science -->
                        <div class="rounded-xl bg-[#162033] border border-slate-800/90 p-3.5 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-sky-500/10 border border-sky-400/30 text-sky-400 flex items-center justify-center shrink-0 text-sm">&#129514;</div>
                            <div>
                                <h3 class="text-xs font-bold text-white">Science</h3>
                                <p class="text-[11px] text-slate-400 leading-snug mt-0.5">Optik &amp; pencahayaan panggung</p>
                            </div>
                        </div>

                        <!-- Technology -->
                        <div class="rounded-xl bg-[#162033] border border-slate-800/90 p-3.5 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-indigo-500/10 border border-indigo-400/30 text-indigo-400 flex items-center justify-center shrink-0 text-sm">&#127899;</div>
                            <div>
                                <h3 class="text-xs font-bold text-white">Technology</h3>
                                <p class="text-[11px] text-slate-400 leading-snug mt-0.5">Simulasi kontrol panggung digital</p>
                            </div>
                        </div>

                        <!-- Engineering -->
                        <div class="rounded-xl bg-[#162033] border border-slate-800/90 p-3.5 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-400/30 text-amber-400 flex items-center justify-center shrink-0 text-sm">&#128736;</div>
                            <div>
                                <h3 class="text-xs font-bold text-white">Engineering</h3>
                                <p class="text-[11px] text-slate-400 leading-snug mt-0.5">Perancangan tata &amp; konstruksi set</p>
                            </div>
                        </div>

                        <!-- Arts -->
                        <div class="rounded-xl bg-[#162033] border border-slate-800/90 p-3.5 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-rose-500/10 border border-rose-400/30 text-rose-400 flex items-center justify-center shrink-0 text-sm">&#127917;</div>
                            <div>
                                <h3 class="text-xs font-bold text-white">Arts</h3>
                                <p class="text-[11px] text-slate-400 leading-snug mt-0.5">Komposisi aktor &amp; suasana adegan</p>
                            </div>
                        </div>

                        <!-- Mathematics (Full Width) -->
                        <div class="sm:col-span-2 rounded-xl bg-[#162033] border border-slate-800/90 p-3.5 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-emerald-500/10 border border-emerald-400/30 text-emerald-400 flex items-center justify-center shrink-0 text-sm">&#128208;</div>
                            <div>
                                <h3 class="text-xs font-bold text-white">Mathematics</h3>
                                <p class="text-[11px] text-slate-400 leading-snug mt-0.5">Proporsi dimensi &amp; koordinat panggung</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- KARTU 4 (Kanan Bawah): HASIL & AKTIVITAS TERBARU -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-sm font-bold tracking-wider uppercase text-[#f2c95c]">
                            HASIL &amp; AKTIVITAS TERBARU
                        </h2>
                        @if ($completedCount === 4)
                            <a href="{{ route('siswa.hasil') }}" class="text-xs font-semibold text-amber-300 hover:underline">
                                Lihat Hasil &amp; Refleksi &rarr;
                            </a>
                        @endif
                    </div>

                    <!-- Ringkasan Skor & Akurasi -->
                    <div class="rounded-xl bg-[#162033] border border-slate-800/90 p-4 flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Skor Akhir Terbaru</p>
                            <p class="text-2xl font-bold text-white mt-0.5">
                                {{ number_format($latestScore) }} <span class="text-xs font-semibold text-amber-400">PTS</span>
                            </p>
                        </div>
                        <div class="px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs font-semibold">
                            {{ $latestAccuracy }}% Akurasi Jawaban
                        </div>
                    </div>

                    <!-- Grafik Batang Riwayat Sesi -->
                    @if ($recentSessions->count() > 0)
                        <div class="h-36 pt-4 px-2 rounded-xl bg-[#0d1422] border border-slate-800/80 flex items-end justify-around gap-2">
                            @foreach ($recentSessions as $sess)
                                @php
                                    $heightPercent = max(12, min(100, round(($sess->total_score / $maxChartScore) * 100)));
                                @endphp
                                <div class="flex-1 flex flex-col items-center h-full justify-end pb-2 group">
                                    <span class="text-[10px] text-amber-300 font-semibold mb-1 opacity-80 group-hover:opacity-100">
                                        {{ $sess->total_score }}
                                    </span>
                                    <div class="w-full max-w-[28px] rounded-t-md bg-gradient-to-t from-[#d49b27] to-[#f6d365] transition-all"
                                         style="height: {{ $heightPercent }}%"></div>
                                    <span class="text-[10px] text-slate-400 mt-1.5">S{{ $sess->session_number }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="h-36 rounded-xl bg-[#0d1422] border border-slate-800/80 flex items-center justify-center text-center px-4">
                            <p class="text-xs text-slate-400">
                                Belum ada riwayat sesi permainan. Klik <strong class="text-amber-300">Mulai Permainan</strong> untuk memulai!
                            </p>
                        </div>
                    @endif
                </div>
            </section>

        </main>
    </div>
</body>
</html>
