<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru &mdash; Di Balik Tirai</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-theater { font-family: 'Cinzel', Georgia, serif; }
        .font-sans-ui { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    </style>
</head>
<body class="font-sans-ui min-h-screen bg-[#090d16] text-slate-100 flex flex-col md:flex-row selection:bg-amber-400 selection:text-slate-950">

    @include('guru.partials.sidebar', ['activeMenu' => 'dashboard'])

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-[#0b101b] border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-theater text-xl md:text-2xl font-bold tracking-wider text-white uppercase">
                    DASHBOARD GURU
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Ringkasan kustomisasi panggung STEAM, refleksi, dan penilaian guru.
                </p>
            </div>

            <div class="px-4 py-2 rounded-full bg-[#151e30] border border-slate-700/80 text-xs font-semibold text-slate-200 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                <span>{{ $teacher->name ?? 'Guru Pengampu' }}</span>
            </div>
        </header>

        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            <!-- 4 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="rounded-2xl bg-[#111827] border border-slate-800/90 p-5 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400">TOTAL SISWA TERDAFTAR</span>
                        <span class="w-7 h-7 rounded-full bg-amber-400/10 text-[#f2c95c] flex items-center justify-center text-xs font-bold">S</span>
                    </div>
                    <div class="text-2xl md:text-3xl font-extrabold text-[#f2c95c]">{{ $totalStudents }} SISWA</div>
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 text-[11px] font-semibold">
                            +{{ $activeTodayStudents }} aktif hari ini
                        </span>
                    </div>
                </div>

                <div class="rounded-2xl bg-[#111827] border border-slate-800/90 p-5 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400">RATA-RATA NILAI GURU</span>
                        <span class="w-7 h-7 rounded-full bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-xs font-bold">N</span>
                    </div>
                    <div class="text-2xl md:text-3xl font-extrabold text-emerald-400">
                        {{ $averageClassGrade !== null ? number_format($averageClassGrade, 1, ',', '.') . ' / 100' : 'Belum Dinilai' }}
                    </div>
                    <div class="text-xs text-slate-400">
                        {{ $gradeCategory }} ({{ $gradedCount }} dinilai)
                    </div>
                </div>

                <div class="rounded-2xl bg-[#111827] border border-slate-800/90 p-5 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400">MISI SELESAI (4/4)</span>
                        <span class="w-7 h-7 rounded-full bg-amber-400/10 text-[#f2c95c] flex items-center justify-center text-xs font-bold">&#10003;</span>
                    </div>
                    <div class="text-2xl md:text-3xl font-extrabold text-[#f2c95c]">{{ $completionPercentage }}%</div>
                    <div class="space-y-1.5">
                        <div class="w-full h-1.5 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full bg-[#f2c95c] rounded-full" style="width: {{ $completionPercentage }}%;"></div>
                        </div>
                        <div class="text-[11px] text-slate-400">{{ $tuntasCount }} dari {{ $totalStudents }} siswa tuntas</div>
                    </div>
                </div>

                <div class="rounded-2xl bg-[#111827] border border-slate-800/90 p-5 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400">JAWABAN REFLEKSI</span>
                        <span class="w-7 h-7 rounded-full bg-amber-400/10 text-[#f2c95c] flex items-center justify-center text-xs font-bold">R</span>
                    </div>
                    <div class="text-2xl md:text-3xl font-extrabold text-white">{{ $totalReflectionsSubmitted }} TERISI</div>
                    <div class="text-xs text-slate-400">Catatan refleksi kustomisasi siswa</div>
                </div>
            </div>

            <!-- Grid Bawah -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <section class="lg:col-span-8 rounded-2xl bg-[#111827] border border-slate-800/90 p-6">
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <h2 class="text-xs font-bold tracking-wider uppercase text-slate-200 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                            <span>AKTIVITAS &amp; HASIL PERMAINAN SISWA TERBARU</span>
                        </h2>
                        <a href="{{ route('guru.hasil.index') }}"
                           class="px-3 py-1.5 rounded-lg bg-[#182234] hover:bg-slate-800 border border-slate-700/80 text-xs font-semibold text-slate-200 transition">
                            Lihat Semua Hasil &rarr;
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-800 text-[10px] font-bold tracking-wider uppercase text-slate-400">
                                    <th class="py-2.5 pr-3">NAMA SISWA</th>
                                    <th class="py-2.5 px-3">KELAS</th>
                                    <th class="py-2.5 px-3">PROGRES MISI (M1-M4)</th>
                                    <th class="py-2.5 px-3">NILAI GURU</th>
                                    <th class="py-2.5 px-3">REFLEKSI</th>
                                    <th class="py-2.5 pl-3 text-right">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/70 text-xs">
                                @forelse ($recentActivities as $row)
                                    <tr class="hover:bg-slate-800/30 transition">
                                        <td class="py-3.5 pr-3 font-semibold text-white whitespace-nowrap">{{ $row['name'] }}</td>
                                        <td class="py-3.5 px-3 text-slate-400 whitespace-nowrap">{{ $row['class_label'] }}</td>
                                        <td class="py-3.5 px-3 whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1">
                                                @for ($m = 1; $m <= 4; $m++)
                                                    @php $st = $row['mission_statuses'][$m] ?? 'locked'; @endphp
                                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $st === 'completed' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : ($st === 'in_progress' ? 'bg-amber-400/15 text-amber-300 border border-amber-400/30' : 'bg-slate-800 text-slate-500') }}">
                                                        M{{ $m }}
                                                    </span>
                                                @endfor
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-3 font-bold whitespace-nowrap {{ $row['teacher_score'] !== null ? 'text-emerald-400' : 'text-slate-400' }}">
                                            {{ $row['teacher_score'] !== null ? $row['teacher_score'] . ' / 100' : 'Belum Dinilai' }}
                                        </td>
                                        <td class="py-3.5 px-3 whitespace-nowrap">
                                            @if ($row['has_reflection'])
                                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 text-[10px] font-semibold">Sudah Diisi</span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-full bg-slate-800 text-slate-400 text-[10px] font-semibold">Belum Diisi</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 pl-3 text-right whitespace-nowrap">
                                            <a href="{{ route('guru.hasil.index') }}"
                                               class="px-3 py-1 rounded-lg bg-[#182234] hover:bg-slate-700 border border-slate-700 text-[11px] font-semibold text-slate-200 transition">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-400 text-xs">Belum ada aktivitas rancangan siswa.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <div class="lg:col-span-4 space-y-5">
                    <section class="rounded-2xl bg-[#111827] border border-slate-800/90 p-5 space-y-4">
                        <h2 class="text-xs font-bold tracking-wider uppercase text-slate-200 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                            <span>PENYELESAIAN TIAP MISI</span>
                        </h2>

                        <div class="space-y-3.5">
                            @foreach ($missionPerformance as $mp)
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-slate-200 font-medium">{{ $mp['label'] }}</span>
                                        <span class="font-bold {{ $mp['number'] % 2 === 1 ? 'text-emerald-400' : 'text-[#f2c95c]' }}">
                                            {{ $mp['percent'] }}%
                                        </span>
                                    </div>
                                    <div class="w-full h-1.5 rounded-full bg-slate-800 overflow-hidden">
                                        <div class="h-full rounded-full {{ $mp['number'] % 2 === 1 ? 'bg-emerald-400' : 'bg-[#f2c95c]' }}"
                                             style="width: {{ $mp['percent'] }}%;"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="rounded-2xl bg-[#111827] border border-slate-800/90 p-5 space-y-3">
                        <h2 class="text-[10px] font-bold tracking-wider uppercase text-slate-400">
                            NAVIGASI CEPAT GURU
                        </h2>
                        <a href="{{ route('guru.siswa.index') }}"
                           class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs flex items-center justify-center gap-2 shadow transition">
                            <span>Kelola Data Siswa</span>
                        </a>
                        <a href="{{ route('guru.refleksi.index') }}"
                           class="w-full py-2.5 px-4 rounded-xl bg-[#182234] hover:bg-slate-800 border border-slate-700/80 text-slate-200 font-semibold text-xs flex items-center justify-center gap-2 transition">
                            <span>Tinjau Jawaban Refleksi</span>
                        </a>
                    </section>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
