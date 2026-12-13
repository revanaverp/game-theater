<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru &mdash; Theater Director</title>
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

    <!-- SIDEBAR PORTAL GURU -->
    @include('guru.partials.sidebar', ['activeGuruMenu' => 'dashboard'])

    <!-- KONTEN UTAMA KANAN -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER BAR -->
        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-white uppercase">
                    DASHBOARD GURU
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Ringkasan aktivitas permainan dan hasil simulasi STEAM siswa.
                </p>
            </div>

            <!-- Badge Guru Aktif -->
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#151e30] border border-slate-700/90 text-slate-200 text-xs font-semibold shadow">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                </svg>
                <span>{{ $teacher->name }}</span>
            </div>
        </header>

        <!-- BODY DASHBOARD -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            <!-- 4 KARTU RINGKASAN STATISTIK -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                <!-- Kartu 1: Total Siswa Terdaftar -->
                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 flex flex-col justify-between shadow-lg">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400">
                            TOTAL SISWA TERDAFTAR
                        </span>
                        <span class="w-8 h-8 rounded-full bg-amber-500/10 border border-amber-400/30 text-amber-300 flex items-center justify-center text-xs">
                            &#128101;
                        </span>
                    </div>
                    <div class="text-2xl md:text-3xl font-bold text-[#f2c95c] mb-3">
                        {{ $totalStudents }} SISWA
                    </div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-[11px] font-semibold">
                            +{{ $activeTodayCount }} aktif hari ini
                        </span>
                    </div>
                </div>

                <!-- Kartu 2: Rata-Rata Nilai Kelas -->
                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 flex flex-col justify-between shadow-lg">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400">
                            RATA-RATA NILAI KELAS
                        </span>
                        <span class="w-8 h-8 rounded-full bg-teal-500/10 border border-teal-400/30 text-teal-300 flex items-center justify-center text-xs">
                            &#9711;
                        </span>
                    </div>
                    <div class="text-2xl md:text-3xl font-bold text-white mb-3">
                        {{ number_format($averageGrade, 1) }} <span class="text-sm font-medium text-slate-400">/ 100</span>
                    </div>
                    <p class="text-xs text-slate-400">
                        Kategori: <span class="text-teal-300 font-semibold">{{ $gradeCategory }}</span>
                    </p>
                </div>

                <!-- Kartu 3: Misi Selesai (4/4) -->
                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 flex flex-col justify-between shadow-lg">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400">
                            MISI SELESAI (4/4)
                        </span>
                        <span class="w-8 h-8 rounded-full bg-amber-500/10 border border-amber-400/30 text-amber-300 flex items-center justify-center text-xs">
                            &#10003;
                        </span>
                    </div>
                    <div class="text-2xl md:text-3xl font-bold text-white mb-2.5">
                        {{ $completionPercent }}%
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden mb-2">
                        <div class="h-full rounded-full bg-gradient-to-r from-[#e2af3b] to-[#f6d365]" style="width: {{ $completionPercent }}%"></div>
                    </div>
                    <p class="text-[11px] text-slate-400">
                        {{ $tuntasCount }} dari {{ $totalStudents }} siswa tuntas
                    </p>
                </div>

                <!-- Kartu 4: Jawaban Refleksi -->
                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 flex flex-col justify-between shadow-lg">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400">
                            JAWABAN REFLEKSI
                        </span>
                        <span class="w-8 h-8 rounded-full bg-sky-500/10 border border-sky-400/30 text-sky-300 flex items-center justify-center text-xs">
                            &#9776;
                        </span>
                    </div>
                    <div class="text-2xl md:text-3xl font-bold text-white mb-3">
                        {{ $submittedReflectionsCount }} TERISI
                    </div>
                    <p class="text-xs text-slate-400">
                        Tercatat di basis data refleksi siswa
                    </p>
                </div>
            </section>

            <!-- GRID BAWAH: TABEL AKTIVITAS TERBARU (7 KOLOM) & PERFORMA + NAVIGASI CEPAT (5 KOLOM) -->
            <section class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

                <!-- Panel Kiri: Aktivitas & Hasil Permainan Siswa Terbaru -->
                <div class="xl:col-span-8 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 shadow-xl">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                            <h2 class="text-xs md:text-sm font-bold tracking-wider uppercase text-white">
                                AKTIVITAS &amp; HASIL PERMAINAN SISWA TERBARU
                            </h2>
                        </div>
                        <a href="{{ route('guru.hasil.index') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#182236] hover:bg-slate-800 border border-slate-700/80 text-xs font-medium text-slate-200 transition">
                            <span>Lihat Semua Hasil</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-800 text-[11px] font-bold tracking-wider uppercase text-slate-400">
                                    <th class="py-3 pr-4">NAMA SISWA</th>
                                    <th class="py-3 px-3">KELAS</th>
                                    <th class="py-3 px-3">PROGRES MISI (M1&ndash;M4)</th>
                                    <th class="py-3 px-3">NILAI AKHIR</th>
                                    <th class="py-3 px-3">REFLEKSI</th>
                                    <th class="py-3 pl-3 text-right">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/70 text-xs md:text-sm">
                                @forelse ($recentActivities as $row)
                                    <tr class="hover:bg-[#162033]/70 transition">
                                        <td class="py-3.5 pr-4 font-semibold text-white whitespace-nowrap">
                                            {{ $row['name'] }}
                                        </td>
                                        <td class="py-3.5 px-3 text-slate-400 text-xs whitespace-nowrap">
                                            {{ $row['class_label'] }}
                                        </td>
                                        <td class="py-3.5 px-3 whitespace-nowrap">
                                            <div class="flex items-center gap-1.5">
                                                @for ($m = 1; $m <= 4; $m++)
                                                    @php $mStatus = $row['mission_badges'][$m] ?? 'locked'; @endphp
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold
                                                        {{ $mStatus === 'completed' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : '' }}
                                                        {{ $mStatus === 'in_progress' ? 'bg-amber-500/20 text-amber-300 border border-amber-400/40' : '' }}
                                                        {{ $mStatus === 'locked' ? 'bg-slate-800 text-slate-500 border border-slate-700/70' : '' }}">
                                                        M{{ $m }}
                                                    </span>
                                                @endfor
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-3 font-bold text-white whitespace-nowrap">
                                            {{ $row['final_score'] !== null ? $row['final_score'] : '&mdash;' }}
                                        </td>
                                        <td class="py-3.5 px-3 whitespace-nowrap">
                                            @if ($row['has_reflection'])
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-[11px] font-semibold">
                                                    Sudah Diisi
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-300 text-[11px] font-semibold">
                                                    Belum Diisi
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 pl-3 text-right whitespace-nowrap">
                                            <a href="{{ route('guru.hasil.index', ['siswa_id' => $row['id']]) }}"
                                               class="inline-flex items-center px-3 py-1 rounded-lg bg-[#182236] hover:bg-amber-400/15 border border-slate-700 hover:border-amber-400/50 text-xs font-medium text-slate-200 hover:text-[#f2c95c] transition">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                                            Belum ada data siswa terdaftar. Silakan tambahkan siswa melalui menu <strong>Data Siswa</strong>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Panel Kanan: Performa Tiap Misi & Navigasi Cepat Guru -->
                <div class="xl:col-span-4 space-y-6">
                    <!-- Performa Tiap Misi -->
                    <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-6 shadow-xl">
                        <div class="flex items-center gap-2 mb-5">
                            <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                            <h2 class="text-xs font-bold tracking-wider uppercase text-white">
                                PERFORMA TIAP MISI
                            </h2>
                        </div>

                        <div class="space-y-4">
                            @foreach ($missionPerformance as $mp)
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1.5">
                                        <span class="text-slate-300 font-medium">{{ $mp['label'] }}</span>
                                        <span class="font-bold text-slate-200">{{ $mp['percent'] }}%</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                                        <div class="h-full rounded-full bg-gradient-to-r from-[#2dd4bf] to-[#4ade80]" style="width: {{ $mp['percent'] }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Navigasi Cepat Guru -->
                    <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-6 shadow-xl">
                        <h2 class="text-[11px] font-bold tracking-wider uppercase text-slate-400 mb-4">
                            NAVIGASI CEPAT GURU
                        </h2>

                        <div class="space-y-3">
                            <a href="{{ route('guru.siswa.index') }}"
                               class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs tracking-wide shadow transition flex items-center justify-center gap-2">
                                <span>&#128101;</span>
                                <span>Kelola Data Siswa</span>
                            </a>

                            <a href="{{ route('guru.soal.index') }}"
                               class="w-full py-3 px-4 rounded-xl bg-[#182236] hover:bg-slate-800 border border-slate-700/90 hover:border-amber-400/50 text-slate-100 font-semibold text-xs tracking-wide transition flex items-center justify-center gap-2">
                                <span>&#9998;</span>
                                <span>Kelola Soal Misi</span>
                            </a>

                            <a href="{{ route('guru.refleksi.index') }}"
                               class="w-full py-3 px-4 rounded-xl bg-[#182236] hover:bg-slate-800 border border-slate-700/90 hover:border-amber-400/50 text-slate-100 font-semibold text-xs tracking-wide transition flex items-center justify-center gap-2">
                                <span>&#9776;</span>
                                <span>Tinjau Jawaban Refleksi</span>
                            </a>
                        </div>
                    </div>
                </div>

            </section>
        </main>
    </div>
</body>
</html>
