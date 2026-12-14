<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jawaban Refleksi Siswa &mdash; Portal Guru Di Balik Tirai</title>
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

    <!-- SIDEBAR GURU -->
    @include('guru.partials.sidebar', ['activeMenu' => 'refleksi'])

    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER -->
        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-white">
                    JAWABAN REFLEKSI SISWA
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Tinjauan penalaran STEAM siswa di balik setiap keputusan kustomisasi panggung Misi 1–4.
                </p>
            </div>

            <a href="{{ route('guru.hasil.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-400/10 border border-amber-400/35 text-[#f2c95c] hover:bg-amber-400/20 text-xs font-semibold transition">
                <span>Beri Nilai Karya Siswa &rarr;</span>
            </a>
        </header>

        <!-- MAIN WORKSPACE -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            <!-- 4 KARTU RINGKASAN REFLEKSI -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5">
                    <p class="text-xs text-slate-400">Total Siswa Terdaftar</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $totalSiswa }}</p>
                    <p class="text-[11px] text-slate-400 mt-2">Akun siswa aktif</p>
                </div>

                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5">
                    <p class="text-xs text-slate-400">Siswa Sudah Mengisi Refleksi</p>
                    <p class="text-3xl font-bold text-emerald-400 mt-2">{{ $submittedStudentsCount }}</p>
                    <p class="text-[11px] text-emerald-300 mt-2">
                        {{ $totalSiswa > 0 ? round(($submittedStudentsCount / $totalSiswa) * 100) : 0 }}% partisipasi siswa
                    </p>
                </div>

                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5">
                    <p class="text-xs text-slate-400">Belum Mengisi Refleksi</p>
                    <p class="text-3xl font-bold text-amber-300 mt-2">{{ $pendingStudentsCount }}</p>
                    <p class="text-[11px] text-slate-400 mt-2">Menunggu penyelesaian misi/refleksi</p>
                </div>

                <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5">
                    <p class="text-xs text-slate-400">Total Lembar Refleksi</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ $totalReflectionsCount }}</p>
                    <p class="text-[11px] text-slate-400 mt-2">Catatan masuk dari seluruh rancangan</p>
                </div>
            </div>

            <!-- FILTER KELAS & STATUS REFLEKSI -->
            <form method="GET" action="{{ route('guru.refleksi.index') }}"
                  class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 flex flex-wrap items-center gap-3">
                <select name="kelas"
                        class="px-3.5 py-2.5 rounded-xl bg-[#151e30] border border-slate-700 text-xs md:text-sm text-slate-200 focus:outline-none focus:border-[#f2c95c]">
                    <option value="">Semua Kelas</option>
                    @foreach ($availableClasses as $kls)
                        <option value="{{ $kls }}" {{ $kelas === $kls ? 'selected' : '' }}>{{ $kls }}</option>
                    @endforeach
                </select>

                <select name="status"
                        class="px-3.5 py-2.5 rounded-xl bg-[#151e30] border border-slate-700 text-xs md:text-sm text-slate-200 focus:outline-none focus:border-[#f2c95c]">
                    <option value="">Semua Status Refleksi</option>
                    <option value="submitted" {{ $statusFilter === 'submitted' ? 'selected' : '' }}>Sudah Mengisi Refleksi</option>
                    <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Belum Mengisi Refleksi</option>
                </select>

                <button type="submit"
                        class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-100 text-xs font-semibold transition cursor-pointer">
                    Terapkan Filter
                </button>

                @if ($kelas !== '' || $statusFilter !== '')
                    <a href="{{ route('guru.refleksi.index') }}"
                       class="px-3.5 py-2.5 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-xs transition">
                        Reset
                    </a>
                @endif
            </form>

            <!-- DAFTAR KARTU JAWABAN REFLEKSI PER SISWA -->
            <div class="space-y-5">
                @forelse ($students as $student)
                    @php
                        $latestReflection = $student->reflections->first();
                        $sessionForReflection = $latestReflection
                            ? $student->gameSessions->firstWhere('id', $latestReflection->game_session_id)
                            : $student->gameSessions->first();

                        $progressByMission = $sessionForReflection
                            ? $sessionForReflection->missionProgresses->keyBy('mission_number')
                            : collect();

                        $m1Choice = $progressByMission->get(1)?->answer_data['dimension'] ?? 'Belum dipilih';
                        $m2Choice = $progressByMission->get(2)?->answer_data['badge_label'] ?? 'Belum dipilih';
                        $m3Choice = $progressByMission->get(3)?->answer_data['mode_badge'] ?? 'Belum dipilih';
                        $m4Choice = $progressByMission->get(4)?->answer_data['filter_badge'] ?? 'Belum dipilih';
                    @endphp

                    <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-6 shadow-xl">
                        <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-800/80">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-amber-400/15 border border-amber-400/35 flex items-center justify-center text-xs font-bold text-[#f2c95c]">
                                    {{ strtoupper(mb_substr($student->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-sm md:text-base font-bold text-white">{{ $student->name }}</h2>
                                        <span class="px-2.5 py-0.5 rounded bg-slate-800 text-slate-300 text-[11px] font-medium">
                                            {{ $student->kelas ?: 'Tanpa Kelas' }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        @ {{ $student->username }}
                                        @if ($latestReflection)
                                            &bull; Rancangan #{{ $sessionForReflection?->session_number ?? '-' }} &bull; Dikirim {{ $latestReflection->submitted_at?->format('d M Y H:i') }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                @if ($latestReflection)
                                    @if (!is_null($sessionForReflection?->teacher_score))
                                        <span class="px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/35 text-[#f2c95c] text-xs font-bold">
                                            Nilai Guru: {{ $sessionForReflection->teacher_score }}/100
                                        </span>
                                    @endif
                                    <span class="px-3.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/35 text-emerald-300 text-xs font-semibold">
                                        &check; Refleksi Terisi (4/4)
                                    </span>
                                @else
                                    <span class="px-3.5 py-1 rounded-full bg-slate-800 border border-slate-700 text-slate-400 text-xs font-semibold">
                                        Belum Mengisi Refleksi
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($latestReflection)
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="rounded-xl bg-[#151e30] border border-slate-800 p-4">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#f2c95c]">
                                            Misi 1 &bull; Ukuran Set
                                        </span>
                                        <span class="text-[10px] px-2 py-0.5 rounded bg-slate-800 text-slate-300">
                                            {{ $m1Choice }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-200 leading-relaxed whitespace-pre-line">
                                        "{{ $latestReflection->misi1_reflection }}"
                                    </p>
                                </div>

                                <div class="rounded-xl bg-[#151e30] border border-slate-800 p-4">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#f2c95c]">
                                            Misi 2 &bull; Blocking Aktor
                                        </span>
                                        <span class="text-[10px] px-2 py-0.5 rounded bg-slate-800 text-slate-300">
                                            {{ $m2Choice }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-200 leading-relaxed whitespace-pre-line">
                                        "{{ $latestReflection->misi2_reflection }}"
                                    </p>
                                </div>

                                <div class="rounded-xl bg-[#151e30] border border-slate-800 p-4">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#f2c95c]">
                                            Misi 3 &bull; Jenis &amp; Arah Lampu
                                        </span>
                                        <span class="text-[10px] px-2 py-0.5 rounded bg-slate-800 text-slate-300">
                                            {{ $m3Choice }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-200 leading-relaxed whitespace-pre-line">
                                        "{{ $latestReflection->misi3_reflection }}"
                                    </p>
                                </div>

                                <div class="rounded-xl bg-[#151e30] border border-slate-800 p-4">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#f2c95c]">
                                            Misi 4 &bull; Warna &amp; Suasana Lampu
                                        </span>
                                        <span class="text-[10px] px-2 py-0.5 rounded bg-slate-800 text-slate-300">
                                            {{ $m4Choice }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-200 leading-relaxed whitespace-pre-line">
                                        "{{ $latestReflection->misi4_reflection }}"
                                    </p>
                                </div>
                            </div>
                        @else
                            <div class="mt-4 rounded-xl bg-[#0d1320] border border-slate-800/80 px-4 py-3 text-xs text-slate-400">
                                Siswa ini belum mengirimkan catatan refleksi pembelajaran.
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-10 text-center text-sm text-slate-400">
                        Belum ada data siswa yang sesuai dengan filter pencarian.
                    </div>
                @endforelse
            </div>

            @if ($students->hasPages())
                <div>
                    {{ $students->links() }}
                </div>
            @endif

        </main>
    </div>

</body>
</html>
