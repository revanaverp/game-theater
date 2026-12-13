<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Misi 1: Menentukan Ukuran Set — Theater Director</title>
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
        $isCompleted = $misi1->status === 'completed';
        $initialSelected = old('option', $selectedCode ?? 'B');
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
                <!-- Step 1: Ukuran Set (Aktif) -->
                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-6 h-6 rounded-full bg-[#f2c95c] text-slate-950 font-bold flex items-center justify-center text-xs shadow">1</span>
                    <span class="font-semibold text-white">Ukuran Set</span>
                </div>

                <span class="w-5 h-[1px] bg-slate-700 shrink-0"></span>

                <!-- Step 2: Blocking -->
                @if ($isCompleted)
                    <a href="{{ route('siswa.misi2') }}" class="flex items-center gap-2 shrink-0 text-slate-300 hover:text-amber-300 transition">
                        <span class="w-6 h-6 rounded-full bg-slate-800 border border-amber-400/50 text-amber-300 font-semibold flex items-center justify-center text-xs">2</span>
                        <span>Blocking</span>
                    </a>
                @else
                    <div class="flex items-center gap-2 shrink-0 text-slate-500">
                        <span class="w-6 h-6 rounded-full bg-slate-800/80 border border-slate-700 flex items-center justify-center text-xs">2</span>
                        <span>Blocking</span>
                    </div>
                @endif

                <span class="w-5 h-[1px] bg-slate-700 shrink-0"></span>

                <!-- Step 3: Jenis Lampu -->
                <div class="flex items-center gap-2 shrink-0 text-slate-500">
                    <span class="w-6 h-6 rounded-full bg-slate-800/80 border border-slate-700 flex items-center justify-center text-xs">3</span>
                    <span>Jenis Lampu</span>
                </div>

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

        <!-- Alert Jika Siswa Mencoba Melompat ke Misi 2 Sebelum Misi 1 Selesai -->
        @if ($errors->has('mission_lock'))
            <div class="max-w-7xl w-full mx-auto px-6 md:px-8 pt-5">
                <div class="px-4 py-3 rounded-xl bg-amber-500/10 border border-amber-400/40 text-amber-200 text-xs md:text-sm flex items-center gap-2.5">
                    <span>🔒</span>
                    <span>{{ $errors->first('mission_lock') }}</span>
                </div>
            </div>
        @endif

        <!-- MAIN WORKSPACE MISI 1 (2 KOLOM) -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- PANEL KIRI (7 Kolom): SIMULASI VISUAL PANGGUNG -->
            <section class="lg:col-span-7 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <!-- Baris Tag STEAM & Luas Panggung -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#172236] border border-emerald-500/30 text-emerald-300 text-xs font-medium">
                            <span>📐</span> Mathematics
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#172236] border border-amber-500/30 text-amber-300 text-xs font-medium">
                            <span>🛠️</span> Engineering
                        </span>
                    </div>

                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-lg bg-[#0d1422] border border-slate-700/80 text-slate-200 text-xs font-semibold">
                        <span class="text-amber-400">⛶</span>
                        <span>Luas Panggung: 10m × 6m</span>
                    </div>
                </div>

                <!-- KANVAS PANGGUNG 2D TOP-DOWN -->
                <div class="relative rounded-xl bg-[#090d16] border border-slate-800 overflow-hidden my-auto">
                    <!-- Tirai Merah Samping Kiri & Kanan -->
                    <div class="pointer-events-none absolute top-0 bottom-7 left-0 w-6 bg-gradient-to-r from-[#6e1423] to-[#3b0710] z-20 shadow-lg"></div>
                    <div class="pointer-events-none absolute top-0 bottom-7 right-0 w-6 bg-gradient-to-l from-[#6e1423] to-[#3b0710] z-20 shadow-lg"></div>

                    <!-- Cahaya Sorot Halus -->
                    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_20%,rgba(242,201,92,0.08),transparent_70%)]"></div>

                    <div class="px-9 py-6">
                        <!-- Label Lebar Atas -->
                        <div class="flex items-center justify-center mb-3">
                            <span class="px-3 py-1 rounded-full bg-[#131c2e] border border-slate-700/80 text-[11px] font-medium text-slate-300">
                                ↔ Lebar: 10 meter
                            </span>
                        </div>

                        <!-- Grid Area Panggung (10m x 6m) -->
                        <div class="relative rounded-xl border border-dashed border-slate-600/80 bg-[#0d1322]/90 p-4 min-h-[290px] flex flex-col justify-between"
                             style="background-image: linear-gradient(to right, rgba(148,163,184,0.06) 1px, transparent 1px), linear-gradient(to bottom, rgba(148,163,184,0.06) 1px, transparent 1px); background-size: 28px 28px;">

                            <!-- Header dalam Area Panggung -->
                            <div class="flex flex-wrap items-center justify-between gap-2 z-10">
                                <span class="text-[11px] font-medium text-slate-400">
                                    Skala 10m × 6m (60 m²)
                                </span>
                                <span id="stageRatioBadge"
                                      class="px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/40 text-emerald-300 text-[11px] font-semibold transition">
                                    Set: 40% • Ruang: 60%
                                </span>
                            </div>

                            <!-- Tengah Panggung: Label Kedalaman, Ruang Aktor Kiri, Kotak Set Properti, Ruang Aktor Kanan -->
                            <div class="relative flex items-center justify-center my-3 min-h-[175px]">
                                <!-- Badge Kedalaman Kiri -->
                                <div class="hidden sm:flex flex-col items-center justify-center px-2.5 py-2 rounded-lg bg-[#131c2e]/95 border border-slate-700/80 text-[10px] text-slate-300 text-center mr-3 shrink-0 z-10">
                                    <span class="text-slate-400">Kedalaman:</span>
                                    <span class="font-bold text-white">6 meter</span>
                                </div>

                                <!-- Label Ruang Aktor Kiri -->
                                <span id="leftActorSpace" class="text-[10px] text-slate-400 text-center px-2 shrink-0 transition-opacity">
                                    Ruang<br>Aktor
                                </span>

                                <!-- KOTAK SET PROPERTI DINAMIS -->
                                <div id="stageSetBox"
                                     style="width: 60%; height: 128px;"
                                     class="rounded-xl border-2 border-[#f2c95c] bg-amber-400/10 px-3 py-2.5 flex flex-col items-center justify-between transition-all duration-300 shadow-[0_0_25px_rgba(242,201,92,0.15)] overflow-hidden">

                                    <!-- Panel Latar -->
                                    <div class="w-4/5 py-0.5 rounded bg-slate-800/90 border border-slate-600/80 text-[9px] tracking-widest uppercase text-slate-300 text-center truncate">
                                        --------- PANEL LATAR ---------
                                    </div>

                                    <!-- Kursi & Meja Props -->
                                    <div class="flex items-center justify-center gap-2.5 my-1 w-full">
                                        <div class="w-4 h-6 rounded border border-amber-400/60 bg-amber-500/15 shrink-0"></div>
                                        <div class="px-3 py-1.5 rounded border border-amber-400/80 bg-amber-500/20 text-[10px] font-bold tracking-wider uppercase text-amber-200 text-center truncate">
                                            MEJA PROPS
                                        </div>
                                        <div class="w-4 h-6 rounded border border-amber-400/60 bg-amber-500/15 shrink-0"></div>
                                    </div>

                                    <!-- Label Dimensi Set Aktif -->
                                    <div id="stageSetLabel" class="text-[10px] font-bold text-[#f2c95c] text-center truncate">
                                        SET SEDANG: 6m × 4m (24 m²)
                                    </div>
                                </div>

                                <!-- Label Ruang Aktor Kanan -->
                                <span id="rightActorSpace" class="text-[10px] text-slate-400 text-center px-2 shrink-0 transition-opacity">
                                    Ruang<br>Aktor
                                </span>
                            </div>

                            <!-- Footer dalam Area Panggung -->
                            <div id="frontActorSpace" class="text-center text-[11px] text-slate-400 z-10">
                                Area Depan Panggung (Sirkulasi Aktor)
                            </div>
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
                    <span>Perhatikan batas ruang gerak aktor di sisi kiri, kanan, dan depan panggung.</span>
                </div>
            </section>

            <!-- PANEL KANAN (5 Kolom): SOAL MISI 1, PILIHAN JAWABAN & FEEDBACK -->
            <section class="lg:col-span-5 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Judul Misi -->
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                        <h2 class="text-xs md:text-sm font-bold tracking-wider uppercase text-[#f2c95c]">
                            MISI 1 — MENENTUKAN UKURAN SET
                        </h2>
                    </div>

                    <!-- Teks Pertanyaan -->
                    <p class="text-xs md:text-sm text-slate-200 leading-relaxed mb-5">
                        Panggung utama berukuran <strong class="text-white">10m × 6m</strong> dan membutuhkan minimal <strong class="text-amber-300">40% ruang kosong</strong> untuk pergerakan aktor. Pilih ukuran set properti (meja, kursi, &amp; latar) yang paling proporsional!
                    </p>

                    <p class="text-xs font-semibold text-slate-400 mb-3">
                        Pilih Ukuran Set Properti:
                    </p>

                    <!-- Validasi Error Form -->
                    @if ($errors->has('option'))
                        <div class="mb-3 px-3.5 py-2.5 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs">
                            {{ $errors->first('option') }}
                        </div>
                    @endif

                    <!-- Form Pilihan Opsi Jawaban -->
                    <form action="{{ route('siswa.misi1.submit') }}" method="POST" id="misi1Form">
                        @csrf
                        <input type="hidden" name="option" id="selectedOptionInput" value="{{ $initialSelected }}">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                            @foreach ($options as $code => $opt)
                                @php
                                    $isSelectedCard = ($initialSelected === $code);
                                @endphp
                                <button type="button"
                                    data-option="{{ $code }}"
                                    data-name="{{ strtoupper($opt['name']) }}"
                                    data-dimension="{{ $opt['dimension'] }}"
                                    data-set-percent="{{ $opt['set_percent'] }}"
                                    data-space-percent="{{ $opt['space_percent'] }}"
                                    data-width-percent="{{ max(34, min(98, $opt['width'] * 10)) }}"
                                    data-height-px="{{ max(82, min(172, $opt['depth'] * 28)) }}"
                                    class="option-card text-left rounded-xl p-3.5 border transition cursor-pointer relative
                                    {{ $isSelectedCard ? 'bg-[#1a2438] border-[#f2c95c] shadow-[0_0_18px_rgba(242,201,92,0.14)]' : 'bg-[#151e30] border-slate-800 hover:border-slate-600' }}">

                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="option-label text-[10px] font-bold tracking-wider uppercase {{ $isSelectedCard ? 'text-[#f2c95c]' : 'text-slate-400' }}">
                                            OPSI {{ $code }}
                                        </span>
                                        <span class="option-check w-4 h-4 rounded-full bg-[#f2c95c] text-slate-950 text-[10px] font-bold flex items-center justify-center {{ $isSelectedCard ? '' : 'hidden' }}">
                                            ✓
                                        </span>
                                    </div>

                                    <div class="text-sm font-bold text-white mb-0.5">
                                        {{ $opt['name'] }}
                                    </div>
                                    <div class="text-xs text-slate-400">
                                        {{ $opt['dimension'] }}
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        <!-- Tombol Konfirmasi Jawaban -->
                        <button type="submit"
                            class="w-full py-3 px-5 rounded-xl bg-[#1c2840] hover:bg-[#243352] border border-amber-400/50 text-[#f2c95c] font-bold text-xs tracking-wider uppercase transition cursor-pointer mb-4">
                            {{ $savedAnswer ? 'Konfirmasi Ulang Jawaban' : 'Konfirmasi Jawaban' }}
                        </button>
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

                <!-- TOMBOL LANJUT KE MISI 2 (Hanya Aktif Jika Misi 1 Sudah Selesai) -->
                <div>
                    @if ($isCompleted)
                        <a href="{{ route('siswa.misi2') }}"
                           class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs md:text-sm tracking-wider uppercase shadow-[0_8px_25px_rgba(242,201,92,0.28)] transition flex items-center justify-center gap-2">
                            <span>LANJUT KE MISI 2: BLOCKING AKTOR</span>
                            <span class="text-xs">▶</span>
                        </a>
                    @else
                        <button type="button" disabled
                            class="w-full py-3.5 px-5 rounded-xl bg-slate-800/80 border border-slate-700/80 text-slate-500 font-bold text-xs md:text-sm tracking-wider uppercase cursor-not-allowed flex items-center justify-center gap-2">
                            <span>🔒 SELESAIKAN MISI 1 UNTUK LANJUT</span>
                        </button>
                    @endif
                </div>
            </section>

        </main>
    </div>

    <!-- SCRIPT INTERAKTIF SIMULASI PANGGUNG & PILIHAN OPSI -->
    <script>
        const optionCards = document.querySelectorAll('.option-card');
        const selectedOptionInput = document.getElementById('selectedOptionInput');
        const stageSetBox = document.getElementById('stageSetBox');
        const stageSetLabel = document.getElementById('stageSetLabel');
        const stageRatioBadge = document.getElementById('stageRatioBadge');
        const leftActorSpace = document.getElementById('leftActorSpace');
        const rightActorSpace = document.getElementById('rightActorSpace');

        function updateStagePreview(card) {
            const code = card.dataset.option;
            const name = card.dataset.name;
            const dimension = card.dataset.dimension;
            const setPercent = parseInt(card.dataset.setPercent, 10);
            const spacePercent = parseInt(card.dataset.spacePercent, 10);
            const widthPercent = card.dataset.widthPercent;
            const heightPx = card.dataset.heightPx;

            // Update input tersembunyi
            selectedOptionInput.value = code;

            // Update styling kartu terpilih
            optionCards.forEach(c => {
                const active = c === card;
                c.classList.toggle('bg-[#1a2438]', active);
                c.classList.toggle('border-[#f2c95c]', active);
                c.classList.toggle('shadow-[0_0_18px_rgba(242,201,92,0.14)]', active);
                c.classList.toggle('bg-[#151e30]', !active);
                c.classList.toggle('border-slate-800', !active);

                const lbl = c.querySelector('.option-label');
                const chk = c.querySelector('.option-check');
                lbl.classList.toggle('text-[#f2c95c]', active);
                lbl.classList.toggle('text-slate-400', !active);
                chk.classList.toggle('hidden', !active);
            });

            // Update ukuran & label kotak set di kanvas panggung
            stageSetBox.style.width = widthPercent + '%';
            stageSetBox.style.height = heightPx + 'px';
            stageSetLabel.textContent = `${name}: ${dimension}`;
            stageRatioBadge.textContent = `Set: ${setPercent}% • Ruang: ${spacePercent}%`;

            // Warna badge rasio & kotak set berdasarkan kelayakan ruang aktor
            const isSafe = spacePercent >= 40 && setPercent >= 25;
            stageRatioBadge.className = isSafe
                ? 'px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/40 text-emerald-300 text-[11px] font-semibold transition'
                : 'px-3 py-1 rounded-full bg-rose-500/15 border border-rose-400/40 text-rose-300 text-[11px] font-semibold transition';

            stageSetBox.classList.toggle('border-[#f2c95c]', isSafe);
            stageSetBox.classList.toggle('border-rose-400', !isSafe);

            // Sembunyikan teks ruang aktor samping jika set memenuhi 100% panggung
            const hideSideText = setPercent >= 95;
            leftActorSpace.classList.toggle('opacity-0', hideSideText);
            rightActorSpace.classList.toggle('opacity-0', hideSideText);
        }

        optionCards.forEach(card => {
            card.addEventListener('click', () => updateStagePreview(card));
        });

        // Inisialisasi preview sesuai pilihan awal
        const initialCard = document.querySelector(`.option-card[data-option="${selectedOptionInput.value}"]`);
        if (initialCard) {
            updateStagePreview(initialCard);
        }
    </script>
</body>
</html>
