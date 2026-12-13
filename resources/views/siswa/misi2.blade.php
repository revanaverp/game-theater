<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Misi 2: Mengatur Posisi Aktor (Blocking) — Theater Director</title>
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
        $isCompleted = $misi2->status === 'completed';
        $initialSelected = old('option', $selectedCode ?? 'C');
    @endphp

    @include('siswa.partials.sidebar', ['activeMenu' => 'misi'])

    <!-- KONTEN UTAMA KANAN -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER BAR DENGAN STEPPER 4 MISI -->
        <header class="min-h-[80px] bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('siswa.dashboard') }}" class="font-theater text-lg md:text-xl font-bold tracking-wider text-[#f2c95c]">
                THEATER DIRECTOR
            </a>

            <!-- Stepper Progress Misi 1 - 4 -->
            <div class="flex items-center gap-2 md:gap-3 text-xs overflow-x-auto py-1">
                <!-- Step 1: Ukuran Set (Selesai - Centang Hijau) -->
                <a href="{{ route('siswa.misi1') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Ukuran Set</span>
                </a>

                <span class="w-5 h-[1px] bg-emerald-500/50 shrink-0"></span>

                <!-- Step 2: Blocking Aktor (Aktif Emas) -->
                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-6 h-6 rounded-full bg-[#f2c95c] text-slate-950 font-bold flex items-center justify-center text-xs shadow">2</span>
                    <span class="font-semibold text-white">Blocking Aktor</span>
                </div>

                <span class="w-5 h-[1px] bg-slate-700 shrink-0"></span>

                <!-- Step 3: Jenis Lampu -->
                @if ($isCompleted)
                    <a href="{{ route('siswa.misi3') }}" class="flex items-center gap-2 shrink-0 text-slate-300 hover:text-amber-300 transition">
                        <span class="w-6 h-6 rounded-full bg-slate-800 border border-amber-400/50 text-amber-300 font-semibold flex items-center justify-center text-xs">3</span>
                        <span>Jenis Lampu</span>
                    </a>
                @else
                    <div class="flex items-center gap-2 shrink-0 text-slate-500">
                        <span class="w-6 h-6 rounded-full bg-slate-800/80 border border-slate-700 flex items-center justify-center text-xs">3</span>
                        <span>Jenis Lampu</span>
                    </div>
                @endif

                <span class="w-5 h-[1px] bg-slate-700 shrink-0"></span>

                <!-- Step 4: Warna Lampu -->
                <div class="flex items-center gap-2 shrink-0 text-slate-500">
                    <span class="w-6 h-6 rounded-full bg-slate-800/80 border border-slate-700 flex items-center justify-center text-xs">4</span>
                    <span>Warna Lampu</span>
                </div>
            </div>

            <!-- Kanan Header: Tombol Petunjuk & Skor -->
            <div class="flex items-center gap-3">

                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#151e30] border border-amber-400/40 text-amber-300 font-semibold text-xs">
                    <span class="text-amber-400">✪</span>
                    <span>SKOR: {{ number_format($session->total_score) }} pts</span>
                </div>
            </div>
        </header>

        <!-- Alert Jika Siswa Mencoba Melompat ke Misi 3 atau Mengirim Ulang -->
        @if ($errors->has('mission_lock'))
            <div class="max-w-7xl w-full mx-auto px-6 md:px-8 pt-5">
                <div class="px-4 py-3 rounded-xl bg-amber-500/10 border border-amber-400/40 text-amber-200 text-xs md:text-sm flex items-center gap-2.5">
                    <span>🔒</span>
                    <span>{{ $errors->first('mission_lock') }}</span>
                </div>
            </div>
        @endif

        @if (session('info'))
            <div class="max-w-7xl w-full mx-auto px-6 md:px-8 pt-5">
                <div class="px-4 py-3 rounded-xl bg-sky-500/10 border border-sky-400/40 text-sky-200 text-xs md:text-sm flex items-center gap-2.5">
                    <span>ℹ️</span>
                    <span>{{ session('info') }}</span>
                </div>
            </div>
        @endif

        <!-- MAIN WORKSPACE MISI 2 (2 KOLOM) -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- PANEL KIRI (6 Kolom): PRATINJAU POSISI AKTOR DI PANGGUNG -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <!-- Baris Tag STEAM & Area Panggung -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#172236] border border-rose-500/30 text-rose-300 text-xs font-medium">
                            <span>🎭</span> Arts
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#172236] border border-amber-500/30 text-amber-300 text-xs font-medium">
                            <span>🛠️</span> Engineering
                        </span>
                    </div>

                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-lg bg-[#0d1422] border border-slate-700/80 text-slate-200 text-xs font-semibold">
                        <span class="text-amber-400">⊞</span>
                        <span>Area Panggung: 9 Zona Blocking</span>
                    </div>
                </div>

                <!-- KANVAS PANGGUNG BLOCKING -->
                <div class="relative rounded-xl bg-[#090d16] border border-slate-800 overflow-hidden my-auto">
                    <!-- Tirai Merah Samping Kiri & Kanan -->
                    <div class="pointer-events-none absolute top-0 bottom-7 left-0 w-6 bg-gradient-to-r from-[#6e1423] to-[#3b0710] z-20 shadow-lg"></div>
                    <div class="pointer-events-none absolute top-0 bottom-7 right-0 w-6 bg-gradient-to-l from-[#6e1423] to-[#3b0710] z-20 shadow-lg"></div>

                    <!-- Cahaya Sorot Trapesium dari Atas -->
                    <div class="pointer-events-none absolute inset-x-16 top-0 bottom-7 bg-gradient-to-b from-amber-200/12 via-amber-100/5 to-transparent"
                         style="clip-path: polygon(25% 0%, 75% 0%, 96% 100%, 4% 100%);"></div>

                    <div class="px-9 py-5">
                        <!-- Header Pratinjau Panggung Depan & Badge Opsi Aktif -->
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4 z-10 relative">
                            <span class="text-xs font-medium text-slate-400">
                                Pratinjau Panggung Depan
                            </span>
                            <span id="stageFormationBadge"
                                  class="px-3.5 py-1 rounded-full bg-amber-400/15 border border-amber-400/50 text-[#f2c95c] text-xs font-semibold transition">
                                Opsi C: Segitiga Seimbang
                            </span>
                        </div>

                        <!-- Area 9 Zona Blocking + Label Kedalaman Kiri + 3 Aktor -->
                        <div class="relative flex items-stretch gap-3 min-h-[260px]">
                            <!-- Label Kedalaman Panggung (Kiri) -->
                            <div class="flex flex-col justify-between py-4 text-[10px] leading-tight shrink-0 select-none">
                                <div>
                                    <span class="font-bold text-slate-200 block">UPSTAGE</span>
                                    <span class="text-slate-500">(Belakang)</span>
                                </div>
                                <div>
                                    <span class="font-bold text-slate-200 block">CENTER</span>
                                    <span class="text-slate-500">(Tengah)</span>
                                </div>
                                <div>
                                    <span class="font-bold text-slate-200 block">DOWNSTAGE</span>
                                    <span class="text-slate-500">(Depan)</span>
                                </div>
                            </div>

                            <!-- Grid 9 Zona & Layer Aktor Interaktif -->
                            <div class="relative flex-1 rounded-xl border border-slate-700/70 bg-[#0d1322]/75 overflow-hidden"
                                 style="background-image: linear-gradient(to right, rgba(148,163,184,0.08) 1px, transparent 1px), linear-gradient(to bottom, rgba(148,163,184,0.08) 1px, transparent 1px); background-size: 33.333% 33.333%;">

                                <!-- Garis SVG Menghubungkan 3 Aktor -->
                                <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 100 100" preserveAspectRatio="none">
                                    <polygon id="actorPolygon"
                                             points="50,24 26,76 74,76"
                                             fill="rgba(242, 201, 92, 0.06)"
                                             stroke="#f2c95c"
                                             stroke-width="0.65"
                                             stroke-dasharray="2,2" />
                                </svg>

                                <!-- AKTOR 1 -->
                                <div id="actorNode1"
                                     style="left: 50%; top: 24%;"
                                     class="absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center transition-all duration-300 z-10">
                                    <div class="w-10 h-10 rounded-full bg-[#1a2438] border-2 border-[#f2c95c] shadow-[0_0_15px_rgba(242,201,92,0.3)] flex items-center justify-center text-amber-300">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                        </svg>
                                    </div>
                                    <span class="mt-1 px-2 py-0.5 rounded bg-slate-900/90 text-[10px] font-semibold text-amber-200 whitespace-nowrap">
                                        Aktor 1
                                    </span>
                                </div>

                                <!-- AKTOR 2 -->
                                <div id="actorNode2"
                                     style="left: 26%; top: 76%;"
                                     class="absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center transition-all duration-300 z-10">
                                    <div class="w-10 h-10 rounded-full bg-[#1a2438] border-2 border-[#f2c95c] shadow-[0_0_15px_rgba(242,201,92,0.3)] flex items-center justify-center text-amber-300">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                        </svg>
                                    </div>
                                    <span class="mt-1 px-2 py-0.5 rounded bg-slate-900/90 text-[10px] font-semibold text-amber-200 whitespace-nowrap">
                                        Aktor 2
                                    </span>
                                </div>

                                <!-- AKTOR 3 -->
                                <div id="actorNode3"
                                     style="left: 74%; top: 76%;"
                                     class="absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center transition-all duration-300 z-10">
                                    <div class="w-10 h-10 rounded-full bg-[#1a2438] border-2 border-[#f2c95c] shadow-[0_0_15px_rgba(242,201,92,0.3)] flex items-center justify-center text-amber-300">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                        </svg>
                                    </div>
                                    <span class="mt-1 px-2 py-0.5 rounded bg-slate-900/90 text-[10px] font-semibold text-amber-200 whitespace-nowrap">
                                        Aktor 3
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Arah Pandang Penonton -->
                        <div class="mt-3 text-center">
                            <span class="text-[10px] tracking-[0.18em] uppercase font-semibold text-slate-400">
                                ARAH PANDANG PENONTON
                            </span>
                        </div>
                    </div>

                    <!-- Lantai Panggung Kayu Bawah -->
                    <div class="h-7 bg-gradient-to-b from-[#8f6239] to-[#694525] border-t-2 border-[#b58354] grid grid-cols-8 divide-x divide-[#59391d]/60">
                        <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
                    </div>
                </div>

                <!-- Catatan Bawah Panel Kiri -->
                <div class="mt-4 px-4 py-2.5 rounded-xl bg-[#0d1422] border border-slate-800/90 flex items-center gap-2 text-xs text-slate-400">
                    <span class="text-amber-400">ⓘ</span>
                    <span>Pratinjau posisi aktor otomatis menyesuaikan pilihan tata letak huruf yang dipilih (tanpa drag-and-drop).</span>
                </div>
            </section>

            <!-- PANEL KANAN (6 Kolom): SOAL MISI 2, 8 PILIHAN TATA LETAK (A-H) & FEEDBACK -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Judul Misi -->
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                        <h2 class="text-xs md:text-sm font-bold tracking-wider uppercase text-[#f2c95c]">
                            MISI 2 — MENGATUR POSISI AKTOR (BLOCKING)
                        </h2>
                    </div>

                    <!-- Teks Pertanyaan -->
                    <p class="text-xs md:text-sm text-slate-200 leading-relaxed mb-5">
                        Tiga aktor sedang berdialog penting. Pilih ilustrasi tata letak posisi aktor (<strong class="text-white">A–H</strong>) dengan <strong class="text-amber-300">komposisi segitiga seimbang</strong> agar seluruh aktor terlihat jelas oleh penonton dan tidak saling menutupi!
                    </p>

                    <p class="text-xs font-semibold text-slate-400 mb-3">
                        Pilih Tata Letak Posisi Aktor (A–H):
                    </p>

                    <!-- Validasi Error Form -->
                    @if ($errors->has('option'))
                        <div class="mb-3 px-3.5 py-2.5 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs">
                            {{ $errors->first('option') }}
                        </div>
                    @endif

                    <!-- Form Pilihan Opsi A-H -->
                    <form action="{{ route('siswa.misi2.submit') }}" method="POST" id="misi2Form">
                        @csrf
                        <input type="hidden" name="option" id="selectedOptionInput" value="{{ $initialSelected }}">

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                            @foreach ($options as $code => $opt)
                                @php
                                    $isSelectedCard = ($initialSelected === $code);
                                @endphp
                                <button type="button"
                                    {{ $isCompleted ? 'disabled' : '' }}
                                    data-option="{{ $code }}"
                                    data-badge="{{ $opt['badge_label'] }}"
                                    data-a1x="{{ $opt['actors'][0]['x'] }}"
                                    data-a1y="{{ $opt['actors'][0]['y'] }}"
                                    data-a2x="{{ $opt['actors'][1]['x'] }}"
                                    data-a2y="{{ $opt['actors'][1]['y'] }}"
                                    data-a3x="{{ $opt['actors'][2]['x'] }}"
                                    data-a3y="{{ $opt['actors'][2]['y'] }}"
                                    class="blocking-card rounded-xl p-3 border text-center transition flex flex-col items-center justify-between min-h-[104px]
                                    {{ $isCompleted ? 'cursor-default' : 'cursor-pointer' }}
                                    {{ $isSelectedCard ? 'bg-[#1a2438] border-[#f2c95c] shadow-[0_0_18px_rgba(242,201,92,0.16)]' : 'bg-[#151e30] border-slate-800 hover:border-slate-600' }}">

                                    <!-- Mini Preview Diagram SVG di dalam Kartu -->
                                    <div class="w-14 h-12 rounded-lg bg-[#0d1322] border border-slate-800/90 flex items-center justify-center mb-2">
                                        <svg class="w-11 h-9" viewBox="0 0 100 100">
                                            @if ($code === 'C')
                                                <polygon points="{{ $opt['actors'][0]['x'] }},{{ $opt['actors'][0]['y'] }} {{ $opt['actors'][1]['x'] }},{{ $opt['actors'][1]['y'] }} {{ $opt['actors'][2]['x'] }},{{ $opt['actors'][2]['y'] }}"
                                                         fill="none" stroke="#f2c95c" stroke-width="3" stroke-dasharray="6,4" />
                                            @endif
                                            @foreach ($opt['actors'] as $dot)
                                                <circle cx="{{ $dot['x'] }}" cy="{{ $dot['y'] }}" r="8.5"
                                                        fill="{{ $isSelectedCard ? '#f2c95c' : '#cbd5e1' }}" />
                                            @endforeach
                                        </svg>
                                    </div>

                                    <!-- Label Huruf & Nama Formasi -->
                                    <div class="flex items-center justify-center gap-1.5 w-full">
                                        <span class="card-badge w-4 h-4 rounded-full text-[10px] font-bold flex items-center justify-center shrink-0
                                            {{ $isSelectedCard ? 'bg-[#f2c95c] text-slate-950' : 'bg-slate-800 text-slate-300' }}">
                                            {{ $code }}
                                        </span>
                                        <span class="card-name text-[11px] font-semibold truncate {{ $isSelectedCard ? 'text-white' : 'text-slate-300' }}">
                                            {{ $opt['name'] }}
                                        </span>
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        <!-- Tombol Konfirmasi Jawaban (Disembunyikan jika sudah selesai agar tidak submit berulang) -->
                        @if (!$isCompleted)
                            <button type="submit"
                                class="w-full py-3 px-5 rounded-xl bg-[#1c2840] hover:bg-[#243352] border border-amber-400/50 text-[#f2c95c] font-bold text-xs tracking-wider uppercase transition cursor-pointer mb-4">
                                {{ $savedAnswer ? 'Konfirmasi Ulang Tata Letak' : 'Konfirmasi Tata Letak Aktor' }}
                            </button>
                        @endif
                    </form>

                    <!-- KOTAK FEEDBACK HASIL JAWABAN DARI DATABASE -->
                    @if ($savedAnswer)
                        @if ($savedAnswer['is_correct'])
                            <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/40 p-4 mb-4">
                                <div class="flex items-center gap-2 text-emerald-300 font-bold text-xs md:text-sm mb-1.5">
                                    <span class="w-4 h-4 rounded-full bg-emerald-400 text-slate-950 flex items-center justify-center text-[10px] font-extrabold">✓</span>
                                    <span>{{ $savedAnswer['feedback_title'] }}</span>
                                </div>
                                <p class="text-xs text-emerald-100/90 leading-relaxed">
                                    {{ $savedAnswer['feedback_message'] }}
                                </p>
                            </div>
                        @else
                            <div class="rounded-xl bg-rose-500/10 border border-rose-500/40 p-4 mb-4">
                                <div class="flex items-center gap-2 text-rose-300 font-bold text-xs md:text-sm mb-1.5">
                                    <span class="w-4 h-4 rounded-full bg-rose-400 text-slate-950 flex items-center justify-center text-[10px] font-extrabold">!</span>
                                    <span>{{ $savedAnswer['feedback_title'] }}</span>
                                </div>
                                <p class="text-xs text-rose-100/90 leading-relaxed">
                                    {{ $savedAnswer['feedback_message'] }}
                                </p>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- TOMBOL LANJUT KE MISI 3 (Hanya Aktif Jika Misi 2 Sudah Selesai) -->
                <div>
                    @if ($isCompleted)
                        <a href="{{ route('siswa.misi3') }}"
                           class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs md:text-sm tracking-wider uppercase shadow-[0_8px_25px_rgba(242,201,92,0.28)] transition flex items-center justify-center gap-2">
                            <span>LANJUT KE MISI 3: JENIS LAMPU</span>
                            <span class="text-xs">▶</span>
                        </a>
                    @else
                        <button type="button" disabled
                            class="w-full py-3.5 px-5 rounded-xl bg-slate-800/80 border border-slate-700/80 text-slate-500 font-bold text-xs md:text-sm tracking-wider uppercase cursor-not-allowed flex items-center justify-center gap-2">
                            <span>🔒 SELESAIKAN MISI 2 UNTUK LANJUT</span>
                        </button>
                    @endif
                </div>
            </section>

        </main>
    </div>

    <!-- SCRIPT INTERAKTIF PRATINJAU POSISI AKTOR -->
    <script>
        const isMissionCompleted = @json($isCompleted);
        const blockingCards = document.querySelectorAll('.blocking-card');
        const selectedOptionInput = document.getElementById('selectedOptionInput');
        const stageFormationBadge = document.getElementById('stageFormationBadge');
        const actorNode1 = document.getElementById('actorNode1');
        const actorNode2 = document.getElementById('actorNode2');
        const actorNode3 = document.getElementById('actorNode3');
        const actorPolygon = document.getElementById('actorPolygon');

        function updateBlockingPreview(card) {
            const code = card.dataset.option;
            const badgeText = card.dataset.badge;
            const a1x = card.dataset.a1x;
            const a1y = card.dataset.a1y;
            const a2x = card.dataset.a2x;
            const a2y = card.dataset.a2y;
            const a3x = card.dataset.a3x;
            const a3y = card.dataset.a3y;

            selectedOptionInput.value = code;
            stageFormationBadge.textContent = badgeText;

            // Pindahkan posisi ketiga aktor di kanvas panggung
            actorNode1.style.left = a1x + '%';
            actorNode1.style.top = a1y + '%';
            actorNode2.style.left = a2x + '%';
            actorNode2.style.top = a2y + '%';
            actorNode3.style.left = a3x + '%';
            actorNode3.style.top = a3y + '%';

            // Perbarui garis hubung SVG antar aktor
            actorPolygon.setAttribute('points', `${a1x},${a1y} ${a2x},${a2y} ${a3x},${a3y}`);

            // Perbarui tampilan aktif pada kartu pilihan
            blockingCards.forEach(c => {
                const active = c === card;
                c.classList.toggle('bg-[#1a2438]', active);
                c.classList.toggle('border-[#f2c95c]', active);
                c.classList.toggle('shadow-[0_0_18px_rgba(242,201,92,0.16)]', active);
                c.classList.toggle('bg-[#151e30]', !active);
                c.classList.toggle('border-slate-800', !active);

                const badge = c.querySelector('.card-badge');
                const name = c.querySelector('.card-name');
                badge.classList.toggle('bg-[#f2c95c]', active);
                badge.classList.toggle('text-slate-950', active);
                badge.classList.toggle('bg-slate-800', !active);
                badge.classList.toggle('text-slate-300', !active);

                name.classList.toggle('text-white', active);
                name.classList.toggle('text-slate-300', !active);
            });
        }

        if (!isMissionCompleted) {
            blockingCards.forEach(card => {
                card.addEventListener('click', () => updateBlockingPreview(card));
            });
        }

        // Inisialisasi posisi aktor sesuai pilihan awal / tersimpan
        const initialCard = document.querySelector(`.blocking-card[data-option="${selectedOptionInput.value}"]`);
        if (initialCard) {
            updateBlockingPreview(initialCard);
        }
    </script>
</body>
</html>
