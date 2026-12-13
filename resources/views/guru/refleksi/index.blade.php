<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jawaban Refleksi Siswa &mdash; Theater Director</title>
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

    @include('guru.partials.sidebar', ['activeGuruMenu' => 'refleksi'])

    <div class="flex-1 flex flex-col min-w-0">

        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-white uppercase">
                    JAWABAN REFLEKSI SISWA
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Tinjau alasan &amp; pertimbangan STEAM siswa pada Misi 1&ndash;4 di setiap sesi permainan.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#151e30] border border-slate-700/90 text-slate-200 text-xs font-semibold shadow">
                <span class="text-[#f2c95c]">{{ $totalReflections }}</span>
                <span>Refleksi Terkirim</span>
            </div>
        </header>

        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            <!-- Filter Pencarian & Kelas -->
            <form method="GET" action="{{ route('guru.refleksi.index') }}"
                  class="rounded-2xl bg-[#111927] border border-slate-800/90 p-4 md:p-5 grid grid-cols-1 md:grid-cols-12 gap-3 items-end shadow-lg">
                <div class="md:col-span-6">
                    <label for="q" class="block text-xs font-semibold text-slate-300 mb-1.5">Cari Nama / Username Siswa</label>
                    <input type="text" id="q" name="q" value="{{ $search }}"
                           placeholder="Ketik nama atau username siswa..."
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-xs md:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c]">
                </div>

                <div class="md:col-span-4">
                    <label for="kelas" class="block text-xs font-semibold text-slate-300 mb-1.5">Filter Kelas</label>
                    <select id="kelas" name="kelas"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-xs md:text-sm text-white focus:outline-none focus:border-[#f2c95c]">
                        <option value="">Semua Kelas</option>
                        @foreach ($classList as $cls)
                            <option value="{{ $cls }}" {{ $classFilter === $cls ? 'selected' : '' }}>{{ $cls }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] text-slate-950 font-bold text-xs uppercase tracking-wider shadow transition cursor-pointer">
                        Filter
                    </button>
                    <a href="{{ route('guru.refleksi.index') }}"
                       class="py-2.5 px-3 rounded-xl bg-[#182236] hover:bg-slate-800 border border-slate-700 text-slate-300 text-xs font-semibold transition">
                        Reset
                    </a>
                </div>
            </form>

            <!-- Daftar Kartu Refleksi Per Siswa & Sesi -->
            <div class="space-y-4">
                @forelse ($items as $item)
                    <article class="rounded-2xl bg-[#111927] border border-slate-800/90 p-6 shadow-xl space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 pb-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-sm md:text-base font-bold text-white">{{ $item['student_name'] }}</h2>
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-800 text-slate-300 text-[11px] font-medium">
                                        Kelas: {{ $item['class_label'] }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-400/15 border border-amber-400/30 text-[#f2c95c] text-[11px] font-semibold">
                                        Sesi #{{ $item['session_number'] }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1">
                                    Username: {{ $item['username'] }}
                                    @if ($item['submitted_at'])
                                        &bull; Dikirim: {{ $item['submitted_at']->format('d M Y H:i') }}
                                    @endif
                                </p>
                            </div>

                            <div class="px-3.5 py-1.5 rounded-xl bg-[#162033] border border-slate-700/80 text-xs font-semibold text-amber-300">
                                Nilai Sesi: {{ $item['final_grade'] }} / 100
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="rounded-xl bg-[#0d1422] border border-slate-800 p-4 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#f2c95c]">Misi 1: Ukuran Set</span>
                                    <span class="text-[11px] text-emerald-300 font-semibold">Pilihan: {{ $item['choices'][1] }}</span>
                                </div>
                                <p class="text-xs text-slate-200 leading-relaxed whitespace-pre-line">{{ $item['misi1_reflection'] }}</p>
                            </div>

                            <div class="rounded-xl bg-[#0d1422] border border-slate-800 p-4 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#f2c95c]">Misi 2: Blocking Aktor</span>
                                    <span class="text-[11px] text-emerald-300 font-semibold">Pilihan: {{ $item['choices'][2] }}</span>
                                </div>
                                <p class="text-xs text-slate-200 leading-relaxed whitespace-pre-line">{{ $item['misi2_reflection'] }}</p>
                            </div>

                            <div class="rounded-xl bg-[#0d1422] border border-slate-800 p-4 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#f2c95c]">Misi 3: Jenis Lampu</span>
                                    <span class="text-[11px] text-emerald-300 font-semibold">Pilihan: {{ $item['choices'][3] }}</span>
                                </div>
                                <p class="text-xs text-slate-200 leading-relaxed whitespace-pre-line">{{ $item['misi3_reflection'] }}</p>
                            </div>

                            <div class="rounded-xl bg-[#0d1422] border border-slate-800 p-4 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#f2c95c]">Misi 4: Warna Lampu</span>
                                    <span class="text-[11px] text-emerald-300 font-semibold">Pilihan: {{ $item['choices'][4] }}</span>
                                </div>
                                <p class="text-xs text-slate-200 leading-relaxed whitespace-pre-line">{{ $item['misi4_reflection'] }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-10 text-center text-slate-400 text-xs">
                        Belum ada jawaban refleksi siswa yang tercatat sesuai filter saat ini.
                    </div>
                @endforelse
            </div>

        </main>
    </div>
</body>
</html>
