<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa &mdash; Di Balik Tirai</title>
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

    @php
        $totalMissionsCount = $totalMissions ?? 4;
        $doneCount = $completedCount ?? 0;
        $sessionsTotal = $totalSessionsCount ?? ($recentSessions->count() ?? 0);
        $reflectionDone = $hasReflection ?? false;
        $gradedScore = $latestGrade ?? ($currentSession?->teacher_score ?? null);
        $teacherNote = $latestFeedback ?? ($currentSession?->teacher_feedback ?? null);
        $primaryActionLabel = $doneCount > 0 && $doneCount < $totalMissionsCount
            ? 'LANJUTKAN RANCANGAN'
            : ($doneCount === $totalMissionsCount ? 'LIHAT / UBAH RANCANGAN' : 'MULAI PERMAINAN');
    @endphp

    @if (\Illuminate\Support\Facades\View::exists('siswa.partials.sidebar'))
        @include('siswa.partials.sidebar', ['activeMenu' => 'dashboard'])
    @else
        <aside class="w-full md:w-24 bg-[#0d1320] border-b md:border-b-0 md:border-r border-slate-800/80 flex md:flex-col items-center justify-between px-4 py-3 md:py-6 shrink-0 z-30">
            <a href="{{ route('siswa.dashboard') }}"
               class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-400/40 flex items-center justify-center text-[#f2c95c] transition shrink-0"
               title="Di Balik Tirai">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5C4 4.67 4.67 4 5.5 4h13c.83 0 1.5.67 1.5 1.5v6.25c0 4.55-3.58 8.25-8 8.25s-8-3.7-8-8.25V5.5Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10h.01M15.5 10h.01M9 14.25c.85 1 1.9 1.5 3 1.5s2.15-.5 3-1.5"/>
                </svg>
            </a>

            <nav class="flex md:flex-col items-center gap-1.5 md:gap-2.5 md:my-auto overflow-x-auto">
                <a href="{{ route('siswa.dashboard') }}"
                   class="w-16 md:w-[68px] py-2 px-1.5 rounded-xl flex flex-col items-center justify-center text-[10px] md:text-[11px] font-semibold bg-amber-400/10 text-[#f2c95c] border border-amber-400/25">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('siswa.misi1') }}"
                   class="w-16 md:w-[68px] py-2 px-1.5 rounded-xl flex flex-col items-center justify-center text-[10px] md:text-[11px] text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 transition">
                    <span>Misi 1–4</span>
                </a>
                <a href="{{ route('siswa.hasil') }}"
                   class="w-16 md:w-[68px] py-2 px-1.5 rounded-xl flex flex-col items-center justify-center text-[10px] md:text-[11px] text-center leading-tight text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 transition">
                    <span>Hasil &amp;<br>Refleksi</span>
                </a>
            </nav>

            <form action="{{ route('siswa.logout') }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit"
                        class="w-16 md:w-[68px] py-2 px-1.5 rounded-xl flex flex-col items-center justify-center text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 text-[10px] md:text-[11px] font-medium transition cursor-pointer">
                    <span>Logout</span>
                </button>
            </form>
        </aside>
    @endif

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-400/30 flex items-center justify-center text-[#f2c95c]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5C4 4.67 4.67 4 5.5 4h13c.83 0 1.5.67 1.5 1.5v6.25c0 4.55-3.58 8.25-8 8.25s-8-3.7-8-8.25V5.5Z"/>
                    </svg>
                </span>
                <div>
                    <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-white">
                        DI BALIK TIRAI
                    </h1>
                    <p class="text-[11px] text-slate-400">Studio Kustomisasi Panggung &amp; Penyutradaraan STEAM</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @if (!empty($user->kelas))
                    <div class="px-3.5 py-1.5 rounded-full bg-[#151e30] border border-slate-700 text-slate-200 text-xs font-medium">
                        Kelas: <span class="text-white font-semibold">{{ $user->kelas }}</span>
                    </div>
                @endif

                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#151e30] border border-amber-400/40 text-[#f2c95c] text-xs font-semibold shadow">
                    <span>Sutradara:</span>
                    <span class="text-white">{{ strtoupper($user->name) }}</span>
                </div>
            </div>
        </header>

        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            @if (session('status'))
                <div class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/35 text-emerald-300 text-xs md:text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <div class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 md:p-7 shadow-xl flex flex-col justify-between relative overflow-hidden">
                    <div class="pointer-events-none absolute top-0 inset-x-0 h-3 flex opacity-75">
                        <div class="flex-1 bg-[#6e1423] rounded-b-full"></div>
                        <div class="flex-1 bg-[#7a1627] rounded-b-full -ml-1"></div>
                        <div class="flex-1 bg-[#6e1423] rounded-b-full -ml-1"></div>
                        <div class="flex-1 bg-[#7a1627] rounded-b-full -ml-1"></div>
                    </div>

                    <div class="pt-2">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-400/30 text-[#f2c95c] text-[11px] font-semibold mb-4">
                            <span>{{ $currentSession ? 'Rancangan Aktif #' . $currentSession->session_number : 'Belum Ada Rancangan' }}</span>
                        </div>

                        <h2 class="text-xl md:text-2xl font-bold text-white leading-snug mb-2.5">
                            Selamat Datang Kembali, Sutradara!
                        </h2>
                        <p class="text-xs md:text-sm text-slate-400 leading-relaxed mb-6">
                            Rancang tata panggung teatermu secara bebas mulai dari ukuran set, posisi blocking aktor, jenis lampu sorot, hingga warna atmosfer adegan. Karya kamu akan ditinjau dan dinilai langsung oleh guru.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <form action="{{ route('siswa.game.start') }}" method="POST" class="flex-1 min-w-[200px]">
                            @csrf
                            <button type="submit"
                                    class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs md:text-sm uppercase tracking-wider shadow-[0_8px_24px_rgba(242,201,92,0.22)] transition flex items-center justify-center gap-2 cursor-pointer">
                                <span>{{ $primaryActionLabel }}</span>
                                <span>&blacktriangleright;</span>
                            </button>
                        </form>

                        @if ($currentSession)
                            <form action="{{ route('siswa.game.start') }}" method="POST"
                                  onsubmit="return confirm('Mulai rancangan panggung baru dari Misi 1? Rancangan lama tetap tersimpan.');">
                                @csrf
                                <input type="hidden" name="restart" value="1">
                                <button type="submit"
                                        class="py-3.5 px-4 rounded-xl bg-[#182236] hover:bg-[#1f2c45] border border-slate-700 text-slate-200 hover:text-[#f2c95c] font-semibold text-xs transition flex items-center gap-2 cursor-pointer">
                                    <span>&#8634;</span>
                                    <span>Rancangan Baru</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 md:p-7 shadow-xl flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-5">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                            <h2 class="text-xs font-bold tracking-wider uppercase text-white">
                                PROGRES MISI PERTUNJUKAN
                            </h2>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-slate-800/90 border border-slate-700 text-[11px] font-semibold text-[#f2c95c]">
                            {{ $doneCount }}/{{ $totalMissionsCount }} Misi Selesai
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @foreach ($missions as $m)
                            @php
                                $status = $m['status'] ?? 'locked';
                                $isDone = $status === 'completed';
                                $isCurrent = $status === 'in_progress';
                                $targetUrl = $m['route'] ?? route('siswa.misi' . $m['number']);
                            @endphp

                            @if ($isDone || $isCurrent)
                                <a href="{{ $targetUrl }}"
                                   class="rounded-xl p-4 border transition flex flex-col justify-between {{ $isDone ? 'bg-emerald-500/5 border-emerald-500/35 hover:border-emerald-400' : 'bg-[#172136] border-[#f2c95c]/60 hover:border-[#f2c95c]' }}">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-xs font-bold {{ $isDone ? 'text-emerald-300' : 'text-[#f2c95c]' }}">
                                            {{ $m['title'] }}
                                        </span>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $isDone ? 'bg-emerald-500/15 text-emerald-300' : 'bg-amber-400/15 text-[#f2c95c]' }}">
                                            {{ $isDone ? 'TERSIMPAN' : 'AKTIF' }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-300 line-clamp-1">
                                        {{ $m['summary'] ?? 'Klik untuk mengatur kustomisasi tahap ini' }}
                                    </p>
                                </a>
                            @else
                                <div class="rounded-xl p-4 bg-[#0d1320]/80 border border-slate-800/80 opacity-60 flex flex-col justify-between">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-xs font-bold text-slate-400">{{ $m['title'] }}</span>
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-800 text-slate-400">
                                            TERKUNCI
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500">Selesaikan tahap sebelumnya terlebih dahulu</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <div class="lg:col-span-7 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 md:p-7 shadow-xl">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                        <h2 class="text-xs font-bold tracking-wider uppercase text-white">
                            PANDUAN PEMBELAJARAN STEAM
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <div class="p-3.5 rounded-xl bg-[#151e30] border border-slate-800">
                            <p class="text-xs font-bold text-sky-300 mb-1">Science (Sains)</p>
                            <p class="text-[11px] text-slate-400 leading-relaxed">Optik cahaya, penyebaran berkas lampu, dan spektrum warna panggung.</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#151e30] border border-slate-800">
                            <p class="text-xs font-bold text-indigo-300 mb-1">Technology (Teknologi)</p>
                            <p class="text-[11px] text-slate-400 leading-relaxed">Simulasi tata lampu digital (Spotlight &amp; Wash) dan filter suasana.</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#151e30] border border-slate-800">
                            <p class="text-xs font-bold text-amber-300 mb-1">Engineering (Teknik)</p>
                            <p class="text-[11px] text-slate-400 leading-relaxed">Perancangan struktur set panggung agar aman dan tidak menghalangi aktor.</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#151e30] border border-slate-800">
                            <p class="text-xs font-bold text-rose-300 mb-1">Arts (Seni)</p>
                            <p class="text-[11px] text-slate-400 leading-relaxed">Komposisi blocking aktor dan estetika visual emosi pertunjukan.</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#151e30] border border-slate-800 sm:col-span-2 lg:col-span-2">
                            <p class="text-xs font-bold text-emerald-300 mb-1">Mathematics (Matematika)</p>
                            <p class="text-[11px] text-slate-400 leading-relaxed">Perhitungan luas set terhadap total luas panggung serta rasio ruang sirkulasi aktor.</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 md:p-7 shadow-xl flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                                <h2 class="text-xs font-bold tracking-wider uppercase text-white">
                                    HASIL &amp; PENILAIAN GURU
                                </h2>
                            </div>
                            <span class="text-[11px] text-slate-400">{{ $sessionsTotal }} Rancangan</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="p-3.5 rounded-xl bg-[#151e30] border border-slate-800">
                                <p class="text-[11px] text-slate-400 mb-1">Nilai Guru Terbaru</p>
                                <p class="text-lg font-extrabold {{ $gradedScore !== null ? 'text-emerald-400' : 'text-amber-300' }}">
                                    {{ $gradedScore !== null ? $gradedScore . ' / 100' : 'Menunggu' }}
                                </p>
                            </div>
                            <div class="p-3.5 rounded-xl bg-[#151e30] border border-slate-800">
                                <p class="text-[11px] text-slate-400 mb-1">Refleksi Sesi Ini</p>
                                <p class="text-sm font-bold {{ $reflectionDone ? 'text-emerald-300' : 'text-slate-300' }}">
                                    {{ $reflectionDone ? 'Sudah Dikirim' : 'Belum Diisi' }}
                                </p>
                            </div>
                        </div>

                        @if (!empty($teacherNote))
                            <div class="p-3.5 rounded-xl bg-amber-500/5 border border-amber-400/25 mb-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#f2c95c] mb-1">Catatan Feedback Guru</p>
                                <p class="text-xs text-slate-300 leading-relaxed">{{ $teacherNote }}</p>
                            </div>
                        @else
                            <p class="text-xs text-slate-400 leading-relaxed mb-4">
                                Selesaikan 4 tahap kustomisasi panggung untuk melihat visual panggung gabungan dan mengisi refleksi pembelajaran.
                            </p>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('siswa.hasil') }}"
                           class="py-2.5 px-3 rounded-xl bg-[#182236] hover:bg-[#202d47] border border-amber-400/40 text-[#f2c95c] font-bold text-xs text-center transition">
                            Hasil Panggung
                        </a>
                        <a href="{{ route('siswa.refleksi') }}"
                           class="py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs text-center transition">
                            {{ $reflectionDone ? 'Lihat Refleksi' : 'Isi Refleksi' }}
                        </a>
                    </div>
                </div>
            </div>

        </main>
    </div>

</body>
</html>
