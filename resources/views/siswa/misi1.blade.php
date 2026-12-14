<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Misi 1: Kustomisasi Ukuran Set &mdash; Di Balik Tirai</title>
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

    <!-- SIDEBAR NAVIGASI SISWA -->
    @include('siswa.partials.sidebar', ['activeMenu' => 'misi'])

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER: Stepper 4 Tahap Kustomisasi (Tanpa Skor) -->
        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-5 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                <a href="{{ route('siswa.misi1') }}"
                   class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#1b2436] border border-[#f2c95c] text-white text-xs font-semibold shadow-[0_0_15px_rgba(242,201,92,0.18)]">
                    <span class="w-4 h-4 rounded-full bg-[#f2c95c] text-slate-950 font-bold text-[10px] flex items-center justify-center">1</span>
                    <span>Ukuran Set</span>
                </a>

                <span class="text-slate-600 text-xs">&rarr;</span>

                @if ($misi1->status === 'completed')
                    <a href="{{ route('siswa.misi2') }}"
                       class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#131b2b] hover:bg-[#1a253b] border border-slate-700 text-slate-200 text-xs font-medium transition">
                        <span class="w-4 h-4 rounded-full bg-slate-700 text-slate-200 font-bold text-[10px] flex items-center justify-center">2</span>
                        <span>Blocking</span>
                    </a>
                @else
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#111724] border border-slate-800 text-slate-500 text-xs font-medium">
                        <span class="w-4 h-4 rounded-full bg-slate-800 text-slate-400 font-bold text-[10px] flex items-center justify-center">2</span>
                        <span>Blocking</span>
                    </div>
                @endif

                <span class="text-slate-700 text-xs">&rarr;</span>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#111724] border border-slate-800 text-slate-500 text-xs font-medium">
                    <span class="w-4 h-4 rounded-full bg-slate-800 text-slate-400 font-bold text-[10px] flex items-center justify-center">3</span>
                    <span>Jenis Lampu</span>
                </div>

                <span class="text-slate-700 text-xs">&rarr;</span>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#111724] border border-slate-800 text-slate-500 text-xs font-medium">
                    <span class="w-4 h-4 rounded-full bg-slate-800 text-slate-400 font-bold text-[10px] flex items-center justify-center">4</span>
                    <span>Warna Lampu</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" id="openHintModal"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#151e30] hover:bg-[#1c2840] border border-slate-700 text-slate-200 text-xs font-medium transition cursor-pointer">
                    <span class="text-amber-400">&#128161;</span>
                    <span>Panduan Proporsi</span>
                </button>

                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#151e30] border border-amber-400/40 text-amber-300 font-semibold text-xs">
                    <span>Rancangan #{{ $session->session_number }}</span>
                </div>
            </div>
        </header>

        <!-- MAIN WORKSPACE -->
        <main class="flex-1 p-5 md:p-8 max-w-7xl w-full mx-auto space-y-5">

            @if ($errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs md:text-sm">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>&bull; {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('status'))
                <div class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/35 text-emerald-300 text-xs md:text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

                <!-- PANEL KIRI (6 Kolom): Simulasi Visual Panggung 2D Top-Down -->
                <div class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-5 md:p-6 shadow-xl flex flex-col justify-between">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-md bg-teal-500/10 border border-teal-500/30 text-teal-300 text-[11px] font-semibold">
                                Mathematics
                            </span>
                            <span class="px-2.5 py-1 rounded-md bg-amber-500/10 border border-amber-500/30 text-amber-300 text-[11px] font-semibold">
                                Engineering
                            </span>
                        </div>
                        <span class="text-xs font-medium text-slate-400">
                            Luas Panggung: <strong class="text-slate-200">10m &times; 6m (60 m&sup2;)</strong>
                        </span>
                    </div>

                    <!-- Kanvas Panggung -->
                    <div class="relative rounded-xl bg-[#0a0f18] border border-slate-800 overflow-hidden flex flex-col justify-between min-h-[370px] md:min-h-[410px]">
                        <div class="pointer-events-none absolute top-0 bottom-10 left-0 w-6 bg-gradient-to-r from-[#590d1a] via-[#751424] to-[#3b0710] z-10"></div>
                        <div class="pointer-events-none absolute top-0 bottom-10 right-0 w-6 bg-gradient-to-l from-[#590d1a] via-[#751424] to-[#3b0710] z-10"></div>

                        <div class="relative z-20 px-9 pt-4">
                            <div class="flex items-center justify-between text-[11px] text-slate-400 mb-1.5">
                                <span id="topConceptLabel" class="font-semibold text-amber-300">{{ $setConcept }}</span>
                                <span id="topDimensionLabel">Skala 10m &times; 6m (60 m&sup2;)</span>
                            </div>
                            <div class="h-px w-full bg-slate-700/80 relative flex items-center justify-center">
                                <span class="px-2 bg-[#0a0f18] text-[10px] text-slate-400">Lebar Panggung: 10 meter</span>
                            </div>
                        </div>

                        <!-- Area Lantai Panggung -->
                        <div class="relative z-20 flex-1 mx-9 my-3 rounded-lg border border-dashed border-slate-700/90 bg-[#0e1522]/90 flex flex-col items-center justify-between p-4">
                            <div class="w-full flex items-center justify-between text-[10px] text-slate-400">
                                <span>Kedalaman: 6m</span>
                                <span id="ratioBadge" class="px-2.5 py-0.5 rounded-full bg-slate-900 border border-slate-700 text-amber-300 font-semibold">
                                    Set: 40% &bull; Ruang Gerak: 60%
                                </span>
                            </div>

                            <!-- Kotak Set Properti Dinamis -->
                            <div id="setStageBox"
                                 style="width: 60%; height: 67%;"
                                 class="my-auto rounded-lg border-2 border-[#f2c95c] bg-amber-400/10 shadow-[0_0_25px_rgba(242,201,92,0.14)] transition-all duration-300 flex flex-col items-center justify-center p-3 text-center relative overflow-hidden">
                                <div class="w-4/5 py-1 px-2 rounded bg-[#2a3346] border border-slate-600/80 text-[9px] font-bold tracking-wider text-slate-200 uppercase mb-1.5">
                                    PANEL LATAR
                                </div>

                                <div class="px-2.5 py-1 rounded bg-[#7c532c] border border-[#b58354] text-[9px] font-bold tracking-wider text-amber-100 uppercase mb-1.5">
                                    AREA SET PROPERTI
                                </div>

                                <p id="setBoxLabel" class="text-[11px] font-bold text-[#f2c95c]">
                                    6m &times; 4m (24 m&sup2;)
                                </p>
                            </div>

                            <div class="w-full flex items-center justify-between text-[10px] text-slate-400">
                                <span>Sisi Kiri Aktor</span>
                                <span class="text-slate-300 font-medium">Area Sirkulasi Aktor</span>
                                <span>Sisi Kanan Aktor</span>
                            </div>
                        </div>

                        <!-- Lantai Kayu -->
                        <div class="relative z-20 h-10 bg-gradient-to-b from-[#8f6239] to-[#694525] border-t-2 border-[#b58354] grid grid-cols-10 divide-x divide-[#59391d]/60">
                            <div></div><div></div><div></div><div></div><div></div>
                            <div></div><div></div><div></div><div></div><div></div>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-[11px] text-slate-400">
                        <div class="flex items-center gap-4">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-xs bg-amber-400/30 border border-[#f2c95c]"></span>
                                <span>Area Set Properti</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-xs border border-dashed border-slate-500"></span>
                                <span>Ruang Gerak Aktor</span>
                            </span>
                        </div>
                        <span class="text-slate-300 font-medium">Total Panggung: 60 m&sup2;</span>
                    </div>
                </div>

                <!-- PANEL KANAN (6 Kolom): Kustomisasi Ukuran & Konsep Set -->
                <div class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-5 md:p-7 shadow-xl flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                            <h2 class="text-xs font-bold tracking-wider uppercase text-[#f2c95c]">
                                {{ $brief['title'] }}
                            </h2>
                        </div>

                        <p class="text-sm text-slate-200 leading-relaxed mb-5">
                            {{ $brief['brief_text'] }}
                        </p>

                        <form action="{{ route('siswa.misi1.submit') }}" method="POST" id="misi1Form" class="space-y-4">
                            @csrf
                            <input type="hidden" name="option" id="selectedOptionInput" value="{{ $selectedCode }}">

                            <!-- Pilihan Cepat Preset / Mode Kustom -->
                            <div>
                                <p class="text-xs font-semibold text-slate-300 mb-2">Pilih Template Ukuran atau Mode Kustom:</p>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                    @foreach ($presets as $code => $opt)
                                        @php
                                            $isSelected = $selectedCode === $code;
                                        @endphp
                                        <button type="button"
                                                data-option="{{ $code }}"
                                                data-width="{{ $opt['width'] }}"
                                                data-depth="{{ $opt['depth'] }}"
                                                class="preset-card text-left p-3 rounded-xl border transition cursor-pointer {{ $isSelected ? 'bg-[#1a2438] border-[#f2c95c]' : 'bg-[#151e30] border-slate-800 hover:border-slate-600' }}">
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-amber-300 mb-0.5">
                                                {{ $code === 'CUSTOM' ? 'KUSTOM' : 'OPSI ' . $code }}
                                            </span>
                                            <span class="block text-xs font-bold text-white leading-tight">
                                                {{ $opt['name'] }}
                                            </span>
                                            <span class="block text-[10px] text-slate-400 mt-1">
                                                {{ $opt['width'] }}m &times; {{ $opt['depth'] }}m
                                            </span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Kontrol Slider Kustom Dimensi Set -->
                            <div class="p-4 rounded-xl bg-[#151e30] border border-slate-800 space-y-4">
                                <div>
                                    <label for="set_concept" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                        Nama / Konsep Set Panggung:
                                    </label>
                                    <input type="text" id="set_concept" name="set_concept"
                                           value="{{ old('set_concept', $setConcept) }}"
                                           placeholder="Contoh: Ruang Tamu Klasik / Hutan Malam"
                                           class="w-full px-3.5 py-2 rounded-lg bg-[#0e1522] border border-slate-700 text-xs text-white focus:outline-none focus:border-[#f2c95c]">
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <div class="flex justify-between text-xs mb-1">
                                            <label for="widthRange" class="font-semibold text-slate-200">Lebar Set:</label>
                                            <span id="widthValueText" class="font-bold text-[#f2c95c]">{{ $customWidth }} meter</span>
                                        </div>
                                        <input type="range" id="widthRange" name="width" min="2" max="10" step="1"
                                               value="{{ old('width', $customWidth) }}"
                                               class="w-full accent-amber-400 cursor-pointer">
                                        <div class="flex justify-between text-[10px] text-slate-500">
                                            <span>2m</span><span>6m</span><span>10m</span>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="flex justify-between text-xs mb-1">
                                            <label for="depthRange" class="font-semibold text-slate-200">Kedalaman Set:</label>
                                            <span id="depthValueText" class="font-bold text-[#f2c95c]">{{ $customDepth }} meter</span>
                                        </div>
                                        <input type="range" id="depthRange" name="depth" min="2" max="6" step="1"
                                               value="{{ old('depth', $customDepth) }}"
                                               class="w-full accent-amber-400 cursor-pointer">
                                        <div class="flex justify-between text-[10px] text-slate-500">
                                            <span>2m</span><span>4m</span><span>6m</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl bg-[#1c263b] hover:bg-[#25334f] border border-amber-400/50 text-[#f2c95c] font-bold text-xs uppercase tracking-wider transition cursor-pointer">
                                SIMPAN RANCANGAN UKURAN SET
                            </button>
                        </form>

                        <!-- Ringkasan Rancangan Tersimpan -->
                        @if ($savedAnswer)
                            <div class="mt-4 rounded-xl p-4 border bg-emerald-500/10 border-emerald-500/40">
                                <p class="text-xs md:text-sm font-bold text-emerald-300 mb-1">
                                    &check; {{ $savedAnswer['feedback_title'] ?? 'Rancangan Ukuran Set Tersimpan!' }}
                                </p>
                                <p class="text-xs text-slate-200 leading-relaxed">
                                    {{ $savedAnswer['feedback_message'] ?? '' }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Tombol Lanjut ke Misi 2 -->
                    <div class="mt-5 pt-4 border-t border-slate-800/80">
                        @if ($misi1->status === 'completed')
                            <a href="{{ route('siswa.misi2') }}"
                               class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs md:text-sm uppercase tracking-wider shadow-[0_8px_24px_rgba(242,201,92,0.25)] transition flex items-center justify-center gap-2">
                                <span>LANJUT KE MISI 2: BLOCKING AKTOR</span>
                                <span>&blacktriangleright;</span>
                            </a>
                        @else
                            <button type="button" disabled
                                    class="w-full py-3.5 px-5 rounded-xl bg-slate-800/80 border border-slate-700 text-slate-500 font-bold text-xs md:text-sm uppercase tracking-wider cursor-not-allowed flex items-center justify-center gap-2">
                                <span>SIMPAN UKURAN SET UNTUK LANJUT KE MISI 2</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL PANDUAN PROPORSI -->
    <div id="hintModal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="max-w-md w-full rounded-2xl bg-[#131c2e] border border-amber-400/40 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#f2c95c]">Panduan Proporsi Panggung</h3>
                <button type="button" id="closeHintModal" class="text-slate-400 hover:text-white text-lg cursor-pointer">&times;</button>
            </div>
            <div class="space-y-2.5 text-xs text-slate-300 leading-relaxed">
                <p>1. Total luas panggung adalah <strong class="text-amber-300">10m &times; 6m = 60 m&sup2;</strong>.</p>
                <p>2. Kamu bebas menentukan ukuran set properti sesuai kebutuhan adegan teatermu—baik set minimalis yang lapang maupun set besar yang megah.</p>
                <p>3. Perhatikan rasio ruang sirkulasi agar aktor tetap memiliki jalur keluar-masuk dan bergerak dengan nyaman.</p>
            </div>
            <button type="button" id="closeHintModalBtn"
                    class="mt-5 w-full py-2.5 rounded-xl bg-amber-400 text-slate-950 font-bold text-xs uppercase tracking-wider cursor-pointer">
                Mengerti
            </button>
        </div>
    </div>

    <script>
        const selectedOptionInput = document.getElementById('selectedOptionInput');
        const presetCards = document.querySelectorAll('.preset-card');
        const widthRange = document.getElementById('widthRange');
        const depthRange = document.getElementById('depthRange');
        const conceptInput = document.getElementById('set_concept');

        const widthValueText = document.getElementById('widthValueText');
        const depthValueText = document.getElementById('depthValueText');
        const setStageBox = document.getElementById('setStageBox');
        const setBoxLabel = document.getElementById('setBoxLabel');
        const ratioBadge = document.getElementById('ratioBadge');
        const topConceptLabel = document.getElementById('topConceptLabel');

        function highlightOption(code) {
            selectedOptionInput.value = code;
            presetCards.forEach(c => {
                const active = c.dataset.option === code;
                c.classList.toggle('bg-[#1a2438]', active);
                c.classList.toggle('border-[#f2c95c]', active);
                c.classList.toggle('bg-[#151e30]', !active);
                c.classList.toggle('border-slate-800', !active);
            });
        }

        function refreshStageSimulation() {
            const w = parseInt(widthRange.value, 10) || 6;
            const d = parseInt(depthRange.value, 10) || 4;
            const area = w * d;
            const setPct = Math.round((area / 60) * 100);
            const spacePct = Math.max(0, 100 - setPct);

            widthValueText.textContent = `${w} meter`;
            depthValueText.textContent = `${d} meter`;

            const visualWidth = Math.max(20, Math.min(100, Math.round((w / 10) * 100)));
            const visualHeight = Math.max(25, Math.min(100, Math.round((d / 6) * 100)));

            setStageBox.style.width = visualWidth + '%';
            setStageBox.style.height = visualHeight + '%';
            setBoxLabel.textContent = `${w}m × ${d}m (${area} m²)`;
            ratioBadge.textContent = `Set: ${setPct}% • Ruang Gerak: ${spacePct}%`;
            topConceptLabel.textContent = conceptInput.value.trim() || 'Set Panggung Kustom';
        }

        presetCards.forEach(card => {
            card.addEventListener('click', () => {
                highlightOption(card.dataset.option);
                widthRange.value = card.dataset.width;
                depthRange.value = card.dataset.depth;
                refreshStageSimulation();
            });
        });

        widthRange.addEventListener('input', () => {
            highlightOption('CUSTOM');
            refreshStageSimulation();
        });

        depthRange.addEventListener('input', () => {
            highlightOption('CUSTOM');
            refreshStageSimulation();
        });

        conceptInput.addEventListener('input', refreshStageSimulation);

        refreshStageSimulation();

        const hintModal = document.getElementById('hintModal');
        document.getElementById('openHintModal').addEventListener('click', () => hintModal.classList.remove('hidden'));
        document.getElementById('closeHintModal').addEventListener('click', () => hintModal.classList.add('hidden'));
        document.getElementById('closeHintModalBtn').addEventListener('click', () => hintModal.classList.add('hidden'));
    </script>
</body>
</html>
