<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pertunjukan Teater — Theater Director</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-theater { font-family: 'Cinzel', Georgia, serif; }
        .font-sans-ui { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    </style>
</head>
<body class="font-sans-ui min-h-screen bg-[#080a0f] text-slate-100 flex flex-col md:flex-row selection:bg-amber-400 selection:text-slate-950">

    @include('siswa.partials.sidebar', ['activeMenu' => 'hasil'])

    <!-- KONTEN UTAMA KANAN -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER BAR DENGAN STEPPER SELESAI -->
        <header class="min-h-[80px] bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('siswa.dashboard') }}" class="font-theater text-lg md:text-xl font-bold tracking-wider text-[#f2c95c]">
                THEATER DIRECTOR
            </a>

            <!-- Stepper Progress Misi 1 - 4 (Semua Centang Hijau) -->
            <div class="flex items-center gap-2 md:gap-3 text-xs overflow-x-auto py-1">
                <a href="{{ route('siswa.misi1') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Ukuran Set</span>
                </a>

                <span class="w-5 h-[1px] bg-emerald-500/50 shrink-0"></span>

                <a href="{{ route('siswa.misi2') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Blocking Aktor</span>
                </a>

                <span class="w-5 h-[1px] bg-emerald-500/50 shrink-0"></span>

                <a href="{{ route('siswa.misi3') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Jenis Lampu</span>
                </a>

                <span class="w-5 h-[1px] bg-emerald-500/50 shrink-0"></span>

                <a href="{{ route('siswa.misi4') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Warna Lampu</span>
                </a>
            </div>

            <!-- Status Penyelesaian Pertunjukan -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#151e30] border border-amber-400/50 text-[#f2c95c] font-bold text-xs tracking-wide shadow">
                <span class="text-amber-400">✪</span>
                <span>PERTUNJUKAN SELESAI!</span>
            </div>
        </header>

        <!-- MAIN WORKSPACE HASIL PERTUNJUKAN TEATER (2 KOLOM) -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- PANEL KIRI (6 Kolom): HASIL PERTUNJUKAN TEATER & NILAI AKHIR -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <!-- Header Judul & Pesan Apresiasi -->
                <div>
                    <div class="flex items-start gap-3.5 mb-5">
                        <div class="w-11 h-11 rounded-xl bg-amber-400/10 border border-amber-400/40 flex items-center justify-center text-[#f2c95c] shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="font-theater text-base md:text-lg font-bold tracking-wide text-[#f2c95c]">
                                HASIL PERTUNJUKAN TEATER
                            </h1>
                            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                                {{ $appreciationText }}
                            </p>
                        </div>
                    </div>

                    <!-- KANVAS PANGGUNG FINAL TERPADU -->
                    <div class="relative rounded-xl bg-[#090d16] border border-slate-800 overflow-hidden mb-5">
                        <!-- Tirai Merah Kiri & Kanan -->
                        <div class="pointer-events-none absolute top-0 bottom-7 left-0 w-6 bg-gradient-to-r from-[#6e1423] to-[#3b0710] z-20 shadow-lg"></div>
                        <div class="pointer-events-none absolute top-0 bottom-7 right-0 w-6 bg-gradient-to-l from-[#6e1423] to-[#3b0710] z-20 shadow-lg"></div>

                        <div class="px-9 py-5">
                            <!-- Area Panggung -->
                            <div class="relative rounded-xl border border-slate-700/80 bg-[#0b101d] min-h-[215px] overflow-hidden flex flex-col justify-between p-4">

                                <!-- Rigging Lampu Atas -->
                                <div class="relative z-20 flex items-center justify-around px-6 pt-1">
                                    <div class="absolute inset-x-4 top-2.5 h-[2px] bg-slate-700"></div>
                                    <div class="relative w-4 h-3 rounded-b bg-slate-700 border border-slate-600"></div>
                                    <div class="relative w-7 h-4 rounded-b bg-white border border-slate-200 shadow-[0_0_22px_rgba(59,130,246,0.95)]"></div>
                                    <div class="relative w-4 h-3 rounded-b bg-slate-700 border border-slate-600"></div>
                                </div>

                                <!-- Kilau Bintang Apresiasi Panggung -->
                                <span class="pointer-events-none absolute left-10 top-12 text-amber-300 text-xs opacity-85">✦</span>
                                <span class="pointer-events-none absolute right-11 top-14 text-amber-300 text-[10px] opacity-80">✦</span>

                                <!-- Sorot Spotlight Biru -->
                                <div class="pointer-events-none absolute inset-0"
                                     style="clip-path: polygon(45% 10%, 55% 10%, 68% 85%, 32% 85%); background: linear-gradient(to bottom, rgba(59,130,246,0.52), rgba(59,130,246,0.22), rgba(59,130,246,0.06));">
                                </div>

                                <!-- Aktor Utama & Set Properti -->
                                <div class="relative z-10 flex flex-col items-center mt-3">
                                    <div class="w-10 h-10 rounded-full bg-[#1a2438] border-2 border-[#60a5fa] shadow-[0_0_25px_rgba(59,130,246,0.65)] flex items-center justify-center text-white">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                        </svg>
                                    </div>
                                    <div class="mt-1.5 flex items-center gap-2">
                                        <span class="w-3.5 h-4 rounded-xs bg-slate-700/80 border border-slate-600"></span>
                                        <span class="px-2.5 py-0.5 rounded bg-slate-900/90 border border-slate-600/80 text-[10px] font-bold text-white">
                                            Aktor Utama
                                        </span>
                                        <span class="w-3.5 h-4 rounded-xs bg-slate-700/80 border border-slate-600"></span>
                                    </div>
                                </div>

                                <!-- Aktor 2 & Aktor 3 -->
                                <div class="relative z-10 flex items-end justify-between px-8 pb-1 mt-3 opacity-60">
                                    <div class="flex flex-col items-center">
                                        <div class="w-7 h-7 rounded-full bg-slate-800 border border-slate-500 flex items-center justify-center text-slate-300">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                            </svg>
                                        </div>
                                        <span class="mt-1 text-[9px] text-slate-400">Aktor 2</span>
                                    </div>

                                    <div class="flex flex-col items-center">
                                        <div class="w-7 h-7 rounded-full bg-slate-800 border border-slate-500 flex items-center justify-center text-slate-300">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                            </svg>
                                        </div>
                                        <span class="mt-1 text-[9px] text-slate-400">Aktor 3</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Siluet Kursi Penonton -->
                            <div class="mt-3 grid grid-cols-7 gap-2 px-6 opacity-35">
                                <div class="h-2.5 rounded-t-full border-t border-x border-slate-500"></div>
                                <div class="h-2.5 rounded-t-full border-t border-x border-slate-500"></div>
                                <div class="h-2.5 rounded-t-full border-t border-x border-slate-500"></div>
                                <div class="h-2.5 rounded-t-full border-t border-x border-slate-500"></div>
                                <div class="h-2.5 rounded-t-full border-t border-x border-slate-500"></div>
                                <div class="h-2.5 rounded-t-full border-t border-x border-slate-500"></div>
                                <div class="h-2.5 rounded-t-full border-t border-x border-slate-500"></div>
                            </div>
                        </div>

                        <!-- Lantai Panggung Kayu Bawah -->
                        <div class="h-7 bg-gradient-to-b from-[#8f6239] to-[#694525] border-t-2 border-[#b58354] grid grid-cols-8 divide-x divide-[#59391d]/60">
                            <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
                        </div>
                    </div>
                </div>

                <!-- KARTU NILAI AKHIR PERTUNJUKAN & PREDIKAT -->
                <div class="rounded-xl bg-[#0d1422] border border-slate-800/90 p-5 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-1">
                            NILAI AKHIR PERTUNJUKAN
                        </div>
                        <div class="flex items-baseline gap-1.5 mb-2.5">
                            <span class="text-3xl md:text-4xl font-extrabold text-[#f2c95c]">{{ $finalGrade }}</span>
                            <span class="text-sm font-semibold text-slate-400">/ 100</span>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/40 text-emerald-300 text-[11px] font-bold">
                            <span>✓</span>
                            <span>{{ $statusBadge }}</span>
                        </div>
                    </div>

                    <!-- Kartu Gelar Sutradara -->
                    <div class="rounded-xl bg-[#141e30] border border-amber-400/35 px-4 py-3 text-center min-w-[165px]">
                        <div class="flex items-center justify-center gap-1.5 text-xs font-bold text-[#f2c95c]">
                            <span>🏆</span>
                            <span>{{ $awardTitle }}</span>
                        </div>
                        <div class="text-[11px] text-slate-300 mt-1">
                            Akurasi: <span class="font-semibold text-white">{{ $accuracy }}%</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- PANEL KANAN (6 Kolom): RINCIAN NILAI SETIAP MISI & TOMBOL REFLEKSI -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Header Rincian & Total Poin Sesi dari Backend -->
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                            <h2 class="text-xs md:text-sm font-bold tracking-wider uppercase text-[#f2c95c]">
                                RINCIAN NILAI SETIAP MISI
                            </h2>
                        </div>

                        <div class="text-xs font-bold text-slate-200">
                            Total: <span class="text-[#f2c95c]">{{ $totalEarnedScore }}</span> / {{ $maxPossibleScore }} Poin
                        </div>
                    </div>

                    <!-- Daftar 4 Kartu Rincian Misi dari Database -->
                    <div class="space-y-3 mb-4">
                        @foreach ($missionBreakdown as $item)
                            <div class="rounded-xl bg-[#151e30] border border-slate-800/90 px-4 py-3.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs md:text-sm font-bold text-white">
                                            {{ $item['title'] }}
                                        </span>
                                        <span class="px-2.5 py-0.5 rounded-md bg-[#1d2942] border border-slate-700 text-[10px] font-medium text-slate-300">
                                            {{ $item['steam_tag'] }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-400 mt-1 truncate">
                                        {{ $item['choice_summary'] }}
                                    </div>
                                </div>

                                <!-- Badge Poin Misi -->
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/40 text-emerald-300 text-xs font-bold shrink-0">
                                    <span>+{{ $item['score'] }} Poin</span>
                                    <span class="w-3.5 h-3.5 rounded-full bg-emerald-400 text-slate-950 flex items-center justify-center text-[9px] font-extrabold">✓</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Kotak Informasi Penyimpanan Otomatis -->
                    <div class="rounded-xl bg-[#0d1422] border border-slate-800/90 p-3.5 flex items-start gap-2.5 text-xs text-slate-300 leading-relaxed mb-4">
                        <span class="text-amber-400 mt-0.5">ⓘ</span>
                        <span>
                            Hasil nilai (Sesi #{{ $session->session_number }}) telah tersimpan otomatis. Lanjutkan ke halaman refleksi untuk menuliskan alasan di balik keputusan penyutradaraanmu.
                        </span>
                    </div>
                </div>

                <!-- TOMBOL AKSI BAWAH: ULANGI PERMAINAN & LANJUT KE REFLEKSI -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <!-- Tombol Ulangi Permainan (Membuat Sesi Baru via Backend) -->
                    <form action="{{ route('siswa.game.start') }}" method="POST" class="sm:col-span-5">
                        @csrf
                        <button type="submit"
                            class="w-full h-full py-3.5 px-4 rounded-xl bg-[#151e30] hover:bg-[#1c2840] border border-slate-700 text-slate-200 font-semibold text-xs tracking-wide transition flex items-center justify-center gap-2 cursor-pointer">
                            <span class="text-sm">↺</span>
                            <span>Ulangi Permainan</span>
                        </button>
                    </form>

                    <!-- Tombol Lanjut ke Refleksi Pembelajaran -->
                    <a href="{{ route('siswa.refleksi') }}"
                       class="sm:col-span-7 py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs tracking-wider uppercase shadow-[0_8px_25px_rgba(242,201,92,0.28)] transition flex items-center justify-center gap-2 text-center">
                        <span>LANJUT KE REFLEKSI PEMBELAJARAN</span>
                        <span class="text-xs">▶</span>
                    </a>
                </div>
            </section>

        </main>
    </div>

</body>
</html>
