<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Permainan Siswa &mdash; Theater Director</title>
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

    @include('guru.partials.sidebar', ['activeGuruMenu' => 'hasil'])

    <div class="flex-1 flex flex-col min-w-0">

        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-white uppercase">
                    HASIL PERMAINAN SISWA
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Rekapitulasi skor Misi 1&ndash;4, nilai akhir, akurasi, dan status penyelesaian tiap sesi permainan.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#151e30] border border-slate-700/90 text-slate-200 text-xs font-semibold shadow">
                <span class="text-[#f2c95c]">{{ $totalSessions }}</span>
                <span>Sesi Tercatat</span>
            </div>
        </header>

        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            <!-- Ringkasan 4 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 shadow-lg">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Sesi Bermain</p>
                    <p class="text-2xl font-bold text-white mt-1.5">{{ $totalSessions }}</p>
                    <p class="text-[11px] text-slate-400 mt-1">Seluruh percobaan siswa</p>
                </div>

                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 shadow-lg">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Sesi Tuntas (4/4 Misi)</p>
                    <p class="text-2xl font-bold text-emerald-400 mt-1.5">{{ $completedSessionsCount }}</p>
                    <p class="text-[11px] text-slate-400 mt-1">Menyelesaikan semua misi</p>
                </div>

                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 shadow-lg">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Rata-rata Nilai Akhir</p>
                    <p class="text-2xl font-bold text-[#f2c95c] mt-1.5">{{ $avgGrade }} <span class="text-xs font-semibold text-slate-400">/ 100</span></p>
                    <p class="text-[11px] text-slate-400 mt-1">Skala penilaian 0&ndash;100</p>
                </div>

                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 shadow-lg">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Rata-rata Akurasi</p>
                    <p class="text-2xl font-bold text-sky-400 mt-1.5">{{ $avgAccuracy }}%</p>
                    <p class="text-[11px] text-slate-400 mt-1">Ketepatan jawaban misi</p>
                </div>
            </div>

            <!-- Filter Pencarian, Kelas & Status -->
            <form method="GET" action="{{ route('guru.hasil.index') }}"
                  class="rounded-2xl bg-[#111927] border border-slate-800/90 p-4 md:p-5 grid grid-cols-1 md:grid-cols-12 gap-3 items-end shadow-lg">
                <div class="md:col-span-5">
                    <label for="q" class="block text-xs font-semibold text-slate-300 mb-1.5">Cari Nama / Username Siswa</label>
                    <input type="text" id="q" name="q" value="{{ $search }}"
                           placeholder="Ketik nama atau username siswa..."
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-xs md:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c]">
                </div>

                <div class="md:col-span-3">
                    <label for="kelas" class="block text-xs font-semibold text-slate-300 mb-1.5">Filter Kelas</label>
                    <select id="kelas" name="kelas"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-xs md:text-sm text-white focus:outline-none focus:border-[#f2c95c]">
                        <option value="">Semua Kelas</option>
                        @foreach ($classList as $cls)
                            <option value="{{ $cls }}" {{ $classFilter === $cls ? 'selected' : '' }}>{{ $cls }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="status" class="block text-xs font-semibold text-slate-300 mb-1.5">Status Sesi</label>
                    <select id="status" name="status"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-xs md:text-sm text-white focus:outline-none focus:border-[#f2c95c]">
                        <option value="">Semua Status</option>
                        <option value="tuntas" {{ $statusFilter === 'tuntas' ? 'selected' : '' }}>Tuntas (4/4)</option>
                        <option value="berjalan" {{ $statusFilter === 'berjalan' ? 'selected' : '' }}>Belum Tuntas</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] text-slate-950 font-bold text-xs uppercase tracking-wider shadow transition cursor-pointer">
                        Filter
                    </button>
                    <a href="{{ route('guru.hasil.index') }}"
                       class="py-2.5 px-3 rounded-xl bg-[#182236] hover:bg-slate-800 border border-slate-700 text-slate-300 text-xs font-semibold transition">
                        Reset
                    </a>
                </div>
            </form>

            <!-- Tabel Rekap Hasil Permainan -->
            <section class="rounded-2xl bg-[#111927] border border-slate-800/90 p-6 shadow-xl">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                        <h2 class="text-xs md:text-sm font-bold tracking-wider uppercase text-white">
                            REKAPITULASI NILAI PER SESI SISWA
                        </h2>
                    </div>
                    <span class="text-xs text-slate-400">Menampilkan {{ $rows->count() }} data sesi</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[920px]">
                        <thead>
                            <tr class="border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                <th class="py-3 px-3">Siswa</th>
                                <th class="py-3 px-3">Kelas</th>
                                <th class="py-3 px-3 text-center">Sesi</th>
                                <th class="py-3 px-3 text-center">M1</th>
                                <th class="py-3 px-3 text-center">M2</th>
                                <th class="py-3 px-3 text-center">M3</th>
                                <th class="py-3 px-3 text-center">M4</th>
                                <th class="py-3 px-3 text-center">Total Poin</th>
                                <th class="py-3 px-3 text-center">Nilai Akhir</th>
                                <th class="py-3 px-3 text-center">Status</th>
                                <th class="py-3 px-3 text-center">Refleksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/70 text-xs">
                            @forelse ($rows as $row)
                                <tr class="hover:bg-slate-800/30 transition">
                                    <td class="py-3.5 px-3">
                                        <p class="font-semibold text-white">{{ $row['student_name'] }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $row['username'] }}</p>
                                    </td>
                                    <td class="py-3.5 px-3 text-slate-300">{{ $row['class_label'] }}</td>
                                    <td class="py-3.5 px-3 text-center font-mono text-amber-300">#{{ $row['session_number'] }}</td>
                                    @for ($m = 1; $m <= 4; $m++)
                                        <td class="py-3.5 px-3 text-center">
                                            <span class="inline-block px-2 py-0.5 rounded font-mono text-[11px]
                                                {{ $row['mission_statuses'][$m] === 'completed' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-slate-800 text-slate-400' }}">
                                                {{ $row['mission_scores'][$m] }}
                                            </span>
                                            <span class="block text-[10px] text-slate-500 mt-0.5">{{ $row['mission_choices'][$m] }}</span>
                                        </td>
                                    @endfor
                                    <td class="py-3.5 px-3 text-center font-semibold text-white">{{ $row['total_score'] }} pts</td>
                                    <td class="py-3.5 px-3 text-center font-bold text-[#f2c95c] text-sm">{{ $row['final_grade'] }}</td>
                                    <td class="py-3.5 px-3 text-center">
                                        @if ($row['is_completed_all'])
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/35 text-emerald-300 text-[10px] font-bold uppercase">
                                                Tuntas (4/4)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-500/35 text-amber-300 text-[10px] font-bold uppercase">
                                                {{ $row['completed_count'] }}/4 Misi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-center">
                                        @if ($row['has_reflection'])
                                            <span class="text-emerald-400 font-semibold">Sudah Isi</span>
                                        @else
                                            <span class="text-slate-500">Belum</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="py-8 text-center text-slate-400 text-xs">
                                        Belum ada data hasil permainan siswa yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>
</body>
</html>
