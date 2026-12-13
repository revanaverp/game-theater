<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Misi 4: Menentukan Warna Lampu — Theater Director</title>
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
        $isCompleted = $misi4->status === 'completed';
        $initialSelected = old('option', $selectedCode ?? 'BIRU');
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
                <!-- Step 1: Ukuran Set (Selesai) -->
                <a href="{{ route('siswa.misi1') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Ukuran Set</span>
                </a>

                <span class="w-5 h-[1px] bg-emerald-500/50 shrink-0"></span>

                <!-- Step 2: Blocking Aktor (Selesai) -->
                <a href="{{ route('siswa.misi2') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Blocking Aktor</span>
                </a>

                <span class="w-5 h-[1px] bg-emerald-500/50 shrink-0"></span>

                <!-- Step 3: Jenis Lampu (Selesai) -->
                <a href="{{ route('siswa.misi3') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Jenis Lampu</span>
                </a>

                <span class="w-5 h-[1px] bg-emerald-500/50 shrink-0"></span>

                <!-- Step 4: Warna Lampu (Aktif Emas) -->
                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-6 h-6 rounded-full bg-[#f2c95c] text-slate-950 font-bold flex items-center justify-center text-xs shadow">4</span>
                    <span class="font-semibold text-white">Warna Lampu</span>
                </div>
            </div>

            <!-- Kanan Header: Badge Skor -->
            <div class="flex items-center gap-3">
                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#151e30] border border-amber-400/40 text-amber-300 font-semibold text-xs">
                    <span class="text-amber-400">✪</span>
                    <span>SKOR: {{ number_format($session->total_score) }} pts</span>
                </div>
            </div>
        </header>

        <!-- Alert Jika Siswa Mencoba Membuka Hasil Akhir Sebelum Selesai atau Mengirim Ulang -->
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

        <!-- MAIN WORKSPACE MISI 4 (2 KOLOM) -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- PANEL KIRI (7 Kolom): SIMULASI WARNA CAHAYA PANGGUNG -->
            <section class="lg:col-span-7 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <!-- Baris Tag STEAM & Suasana Aktif -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#172236] border border-sky-500/30 text-sky-300 text-xs font-medium">
                            <span>🧪</span> Science
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#172236] border border-rose-500/30 text-rose-300 text-xs font-medium">
                            <span>🎭</span> Arts
                        </span>
                    </div>

                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-lg bg-[#0d1422] border border-slate-700/80 text-slate-200 text-xs font-semibold">
                        <span id="topMoodDot" class="w-2.5 h-2.5 rounded-full bg-[#3b82f6] transition-colors"></span>
                        <span id="topMoodBadge">Suasana Aktif: Melankolis &amp; Malam (Biru)</span>
                    </div>
                </div>

                <!-- KANVAS SIMULASI FILTER WARNA LAMPU -->
                <div class="relative rounded-xl bg-[#090d16] border border-slate-800 overflow-hidden my-auto">
                    <!-- Tirai Merah Samping Kiri & Kanan -->
                    <div class="pointer-events-none absolute top-0 bottom-7 left-0 w-6 bg-gradient-to-r from-[#6e1423] to-[#3b0710] z-20 shadow-lg"></div>
                    <div class="pointer-events-none absolute top-0 bottom-7 right-0 w-6 bg-gradient-to-l from-[#6e1423] to-[#3b0710] z-20 shadow-lg"></div>

                    <div class="px-9 py-5">
                        <!-- Header Adegan & Badge Filter Aktif -->
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3 z-10 relative">
                            <span class="text-xs font-medium text-slate-400">
                                Adegan Penutup (3 Aktor)
                            </span>
                            <span id="filterActiveBadge"
                                  class="px-3.5 py-1 rounded-full bg-amber-400/15 border border-amber-400/50 text-[#f2c95c] text-xs font-semibold transition">
                                Filter: Biru (Melankolis)
                            </span>
                        </div>

                        <!-- Area Panggung dengan Spotlight Berwarna -->
                        <div class="relative rounded-xl border border-slate-700/80 bg-[#0b101d] min-h-[250px] overflow-hidden flex flex-col justify-between p-4">

                            <!-- Rigging Bar Lampu Atas -->
                            <div class="relative z-20 flex items-center justify-around px-6 pt-1">
                                <div class="absolute inset-x-4 top-2.5 h-[2px] bg-slate-700"></div>
                                <div class="relative w-5 h-3.5 rounded-b bg-slate-700 border border-slate-600"></div>
                                <!-- Lampu Tengah dengan Lensa Filter Warna -->
                                <div id="rigFilterLamp"
                                     class="relative w-7 h-4 rounded-b bg-white border border-slate-200 shadow-[0_0_22px_rgba(59,130,246,0.95)] transition-all duration-300"></div>
                                <div class="relative w-5 h-3.5 rounded-b bg-slate-700 border border-slate-600"></div>
                            </div>

                            <!-- KERUCUT CAHAYA SPOTLIGHT BERWARNA DINAMIS -->
                            <div id="coloredSpotlightBeam"
                                 class="pointer-events-none absolute inset-0 transition-all duration-300"
                                 style="clip-path: polygon(46% 10%, 54% 10%, 67% 85%, 33% 85%); background: linear-gradient(to bottom, rgba(59,130,246,0.52), rgba(59,130,246,0.24), rgba(59,130,246,0.07));">
                            </div>

                            <!-- AKTOR UTAMA (Puncak Segitiga) -->
                            <div class="relative z-10 flex flex-col items-center mt-4">
                                <div id="mainActorRing"
                                     class="w-11 h-11 rounded-full bg-[#1a2438] border-2 border-[#60a5fa] shadow-[0_0_25px_rgba(59,130,246,0.60)] flex items-center justify-center text-white transition-all duration-300">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                    </svg>
                                </div>
                                <span class="mt-1.5 px-2.5 py-0.5 rounded bg-slate-900/90 border border-slate-600/80 text-[10px] font-bold text-white">
                                    Aktor Utama
                                </span>
                            </div>

                            <!-- BARIS BAWAH: AKTOR 2, SET PROPERTI, & AKTOR 3 -->
                            <div class="relative z-10 flex items-end justify-between px-6 pb-2 mt-4 opacity-45">
                                <div class="flex flex-col items-center">
                                    <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-500 flex items-center justify-center text-slate-300">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                        </svg>
                                    </div>
                                    <span class="mt-1 text-[10px] font-medium text-slate-400">Aktor 2</span>
                                </div>

                                <div class="px-4 py-1.5 rounded border border-slate-600/80 bg-slate-800/70 text-[9px] tracking-wider uppercase text-slate-400">
                                    Set Properti
                                </div>

                                <div class="flex flex-col items-center">
                                    <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-500 flex items-center justify-center text-slate-300">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                        </svg>
                                    </div>
                                    <span class="mt-1 text-[10px] font-medium text-slate-400">Aktor 3</span>
                                </div>
                            </div>
                        </div>

                        <!-- Siluet Kursi Penonton -->
                        <div class="mt-3 grid grid-cols-7 gap-2 px-6 opacity-35">
                            <div class="h-3 rounded-t-full border-t border-x border-slate-500"></div>
                            <div class="h-3 rounded-t-full border-t border-x border-slate-500"></div>
                            <div class="h-3 rounded-t-full border-t border-x border-slate-500"></div>
                            <div class="h-3 rounded-t-full border-t border-x border-slate-500"></div>
                            <div class="h-3 rounded-t-full border-t border-x border-slate-500"></div>
                            <div class="h-3 rounded-t-full border-t border-x border-slate-500"></div>
                            <div class="h-3 rounded-t-full border-t border-x border-slate-500"></div>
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
                    <span>Perubahan warna cahaya memengaruhi emosi adegan serta tampilan visual kostum dan properti di atas panggung.</span>
                </div>
            </section>

            <!-- PANEL KANAN (5 Kolom): SOAL MISI 4, 5 PILIHAN WARNA & FEEDBACK -->
            <section class="lg:col-span-5 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Judul Misi -->
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                        <h2 class="text-xs md:text-sm font-bold tracking-wider uppercase text-[#f2c95c]">
                            MISI 4 — MENENTUKAN WARNA LAMPU
                        </h2>
                    </div>

                    <!-- Teks Pertanyaan -->
                    <p class="text-xs md:text-sm text-slate-200 leading-relaxed mb-4">
                        Adegan penutup berlangsung pada <strong class="text-amber-300">malam hari yang sunyi dan menyentuh emosi (melankolis)</strong>. Pilih warna lampu panggung yang paling tepat untuk membangun suasana tersebut!
                    </p>

                    <!-- Validasi Error Form -->
                    @if ($errors->has('option'))
                        <div class="mb-3 px-3.5 py-2.5 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs">
                            {{ $errors->first('option') }}
                        </div>
                    @endif

                    <!-- Form Pilihan Warna Lampu -->
                    <form action="{{ route('siswa.misi4.submit') }}" method="POST" id="misi4Form">
                        @csrf
                        <input type="hidden" name="option" id="selectedOptionInput" value="{{ $initialSelected }}">

                        <div class="space-y-2.5 mb-4">
                            @foreach ($options as $code => $opt)
                                @php
                                    $isSelectedCard = ($initialSelected === $code);
                                @endphp
                                <button type="button"
                                    {{ $isCompleted ? 'disabled' : '' }}
                                    data-option="{{ $code }}"
                                    data-dot-hex="{{ $opt['dot_hex'] }}"
                                    data-beam-top="{{ $opt['beam_rgba_top'] }}"
                                    data-beam-mid="{{ $opt['beam_rgba_mid'] }}"
                                    data-beam-bot="{{ $opt['beam_rgba_bot'] }}"
                                    data-glow="{{ $opt['glow_rgba'] }}"
                                    data-border-hex="{{ $opt['border_hex'] }}"
                                    data-top-badge="{{ $opt['top_badge'] }}"
                                    data-filter-badge="{{ $opt['filter_badge'] }}"
                                    class="color-card w-full text-left rounded-xl px-4 py-3 border transition flex items-center justify-between gap-3
                                    {{ $isCompleted ? 'cursor-default' : 'cursor-pointer' }}
                                    {{ $isSelectedCard ? 'bg-[#1a2438] border-[#f2c95c] shadow-[0_0_18px_rgba(242,201,92,0.16)]' : 'bg-[#151e30] border-slate-800 hover:border-slate-600' }}">

                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <!-- Lingkaran Warna Filter -->
                                        <span class="w-4 h-4 rounded-full shrink-0 shadow"
                                              style="background-color: {{ $opt['dot_hex'] }};"></span>

                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="color-name text-xs md:text-sm font-bold w-14 shrink-0 {{ $isSelectedCard ? 'text-white' : 'text-slate-200' }}">
                                                {{ $opt['name'] }}
                                            </span>
                                            <span class="text-xs text-slate-400 truncate">
                                                {{ $opt['mood'] }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Radio / Check Indicator -->
                                    <div class="color-indicator w-5 h-5 rounded-full flex items-center justify-center shrink-0 text-xs font-bold transition
                                        {{ $isSelectedCard ? 'bg-[#f2c95c] text-slate-950' : 'border border-slate-600 text-transparent' }}">
                                        ✓
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        <!-- Tombol Konfirmasi Jawaban (Disembunyikan jika sudah selesai) -->
                        @if (!$isCompleted)
                            <button type="submit"
                                class="w-full py-3 px-5 rounded-xl bg-[#1c2840] hover:bg-[#243352] border border-amber-400/50 text-[#f2c95c] font-bold text-xs tracking-wider uppercase transition cursor-pointer mb-4">
                                {{ $savedAnswer ? 'Konfirmasi Ulang Warna Lampu' : 'Konfirmasi Warna Lampu' }}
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

                <!-- TOMBOL SELESAIKAN MISI & LIHAT HASIL (Hanya Aktif Jika Misi 4 Sudah Selesai) -->
                <div>
                    @if ($isCompleted)
                        <a href="{{ route('siswa.hasil') }}"
                           class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs md:text-sm tracking-wider uppercase shadow-[0_8px_25px_rgba(242,201,92,0.28)] transition flex items-center justify-center gap-2">
                            <span>SELESAIKAN MISI &amp; LIHAT HASIL</span>
                            <span class="text-xs">▶</span>
                        </a>
                    @else
                        <button type="button" disabled
                            class="w-full py-3.5 px-5 rounded-xl bg-slate-800/80 border border-slate-700/80 text-slate-500 font-bold text-xs md:text-sm tracking-wider uppercase cursor-not-allowed flex items-center justify-center gap-2">
                            <span>🔒 SELESAIKAN MISI 4 UNTUK LIHAT HASIL</span>
                        </button>
                    @endif
                </div>
            </section>

        </main>
    </div>

    <!-- SCRIPT INTERAKTIF SIMULASI FILTER WARNA LAMPU -->
    <script>
        const isMissionCompleted = @json($isCompleted);
        const colorCards = document.querySelectorAll('.color-card');
        const selectedOptionInput = document.getElementById('selectedOptionInput');
        const topMoodDot = document.getElementById('topMoodDot');
        const topMoodBadge = document.getElementById('topMoodBadge');
        const filterActiveBadge = document.getElementById('filterActiveBadge');
        const coloredSpotlightBeam = document.getElementById('coloredSpotlightBeam');
        const rigFilterLamp = document.getElementById('rigFilterLamp');
        const mainActorRing = document.getElementById('mainActorRing');

        function updateColorPreview(card) {
            const code = card.dataset.option;
            const dotHex = card.dataset.dotHex;
            const beamTop = card.dataset.beamTop;
            const beamMid = card.dataset.beamMid;
            const beamBot = card.dataset.beamBot;
            const glow = card.dataset.glow;
            const borderHex = card.dataset.borderHex;
            const topBadge = card.dataset.topBadge;
            const filterBadge = card.dataset.filterBadge;

            selectedOptionInput.value = code;
            topMoodDot.style.backgroundColor = dotHex;
            topMoodBadge.textContent = topBadge;
            filterActiveBadge.textContent = filterBadge;

            // Ubah warna kerucut cahaya spotlight & glow aktor utama secara live
            coloredSpotlightBeam.style.background = `linear-gradient(to bottom, ${beamTop}, ${beamMid}, ${beamBot})`;
            rigFilterLamp.style.boxShadow = `0 0 22px ${glow}`;
            mainActorRing.style.borderColor = borderHex;
            mainActorRing.style.boxShadow = `0 0 25px ${glow}`;

            // Perbarui tampilan aktif pada kartu warna
            colorCards.forEach(c => {
                const active = c === card;
                c.classList.toggle('bg-[#1a2438]', active);
                c.classList.toggle('border-[#f2c95c]', active);
                c.classList.toggle('shadow-[0_0_18px_rgba(242,201,92,0.16)]', active);
                c.classList.toggle('bg-[#151e30]', !active);
                c.classList.toggle('border-slate-800', !active);

                const name = c.querySelector('.color-name');
                const indicator = c.querySelector('.color-indicator');

                name.classList.toggle('text-white', active);
                name.classList.toggle('text-slate-200', !active);

                indicator.classList.toggle('bg-[#f2c95c]', active);
                indicator.classList.toggle('text-slate-950', active);
                indicator.classList.toggle('border', !active);
                indicator.classList.toggle('border-slate-600', !active);
                indicator.classList.toggle('text-transparent', !active);
            });
        }

        if (!isMissionCompleted) {
            colorCards.forEach(card => {
                card.addEventListener('click', () => updateColorPreview(card));
            });
        }

        // Inisialisasi preview warna lampu sesuai pilihan awal / tersimpan
        const initialCard = document.querySelector(`.color-card[data-option="${selectedOptionInput.value}"]`);
        if (initialCard) {
            updateColorPreview(initialCard);
        }
    </script>
</body>
</html>
