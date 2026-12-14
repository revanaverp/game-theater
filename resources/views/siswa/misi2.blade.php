<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Misi 2: Mengatur Posisi Aktor (Blocking) — Di Balik Tirai</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-theater { font-family: 'Cinzel', Georgia, serif; }
        .font-sans-ui { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .actor-node { touch-action: none; user-select: none; }
    </style>
</head>
<body class="font-sans-ui min-h-screen bg-[#080a0f] text-slate-100 flex flex-col md:flex-row selection:bg-amber-400 selection:text-slate-950">

    @php
        $isCompleted = $misi2->status === 'completed';
        $initialSelected = old('option', $selectedCode ?? 'C');
        $initialA1X = (int) old('actor1_x', $actors[0]['x'] ?? 50);
        $initialA1Y = (int) old('actor1_y', $actors[0]['y'] ?? 24);
        $initialA2X = (int) old('actor2_x', $actors[1]['x'] ?? 26);
        $initialA2Y = (int) old('actor2_y', $actors[1]['y'] ?? 76);
        $initialA3X = (int) old('actor3_x', $actors[2]['x'] ?? 74);
        $initialA3Y = (int) old('actor3_y', $actors[2]['y'] ?? 76);
        $initialFormationName = old('formation_name', $savedAnswer['option_name'] ?? ($presets[$initialSelected]['name'] ?? 'Segitiga'));
        $initialBadgeLabel = $savedAnswer['badge_label'] ?? ($presets[$initialSelected]['badge_label'] ?? 'Opsi C: Segitiga Seimbang');
    @endphp

    <!-- SIDEBAR NAVIGASI KIRI (3 MENU UTAMA + LOGOUT) -->
    <aside class="w-full md:w-24 bg-[#0d1320] border-b md:border-b-0 md:border-r border-slate-800/80 flex md:flex-col items-center justify-between px-4 py-3 md:py-6 shrink-0 z-30">
        <!-- Logo Topeng Teater -->
        <a href="{{ route('siswa.dashboard') }}" class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-400/40 flex items-center justify-center text-amber-400 shadow-inner hover:bg-amber-500/20 transition" title="Kembali ke Dashboard">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5C4 4.67 4.67 4 5.5 4h13c.83 0 1.5.67 1.5 1.5v6.25c0 4.55-3.58 8.25-8 8.25s-8-3.7-8-8.25V5.5Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10h.01M15.5 10h.01M9 14.25c.85 1 1.9 1.5 3 1.5s2.15-.5 3-1.5"/>
            </svg>
        </a>

        <!-- Menu Navigasi Tengah (Dashboard, Misi 1–4, Hasil & Refleksi) -->
        <nav class="flex md:flex-col items-center gap-2 md:gap-5 md:my-auto">
            <!-- Dashboard -->
            <a href="{{ route('siswa.dashboard') }}"
               class="flex flex-col items-center justify-center px-3 py-2 rounded-xl text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 text-[11px] text-center transition">
                <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Misi 1-4 (Aktif) -->
            <a href="{{ route('siswa.misi2') }}"
               class="relative flex flex-col items-center justify-center px-2.5 py-2 rounded-xl bg-amber-400/10 text-[#f2c95c] font-semibold text-[11px] text-center leading-tight transition">
                <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 0 1 0 .656l-5.603 3.113a.375.375 0 0 1-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112Z"/>
                </svg>
                <span>Misi 1–4</span>
            </a>

            <!-- Hasil & Refleksi -->
            <a href="{{ route('siswa.hasil') }}"
               class="flex flex-col items-center justify-center px-2.5 py-2 rounded-xl text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 text-[11px] text-center leading-tight transition">
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span>Hasil &amp;<br class="hidden md:inline"> Refleksi</span>
            </a>
        </nav>

        <!-- Tombol Logout -->
        <form action="{{ route('siswa.logout') }}" method="POST">
            @csrf
            <button type="submit"
                title="Keluar dari akun"
                class="flex flex-col items-center justify-center px-3 py-2 rounded-xl text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/30 text-[11px] font-medium transition cursor-pointer">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </aside>

    <!-- KONTEN UTAMA KANAN -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER BAR DENGAN STEPPER 4 MISI (TANPA SKOR OTOMATIS) -->
        <header class="min-h-[80px] bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('siswa.dashboard') }}" class="font-theater text-lg md:text-xl font-bold tracking-wider text-[#f2c95c]">
                DI BALIK TIRAI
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

            <!-- Kanan Header: Tombol Petunjuk & Status Mode Bebas -->
            <div class="flex items-center gap-3">
                <button type="button" id="openHintModal"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#151e30] hover:bg-[#1c2840] border border-slate-700 text-slate-200 text-xs font-medium transition cursor-pointer">
                    <span class="text-amber-400">💡</span>
                    <span>Petunjuk</span>
                </button>

                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#151e30] border border-amber-400/40 text-amber-300 font-semibold text-xs">
                    <span class="text-amber-400">✦</span>
                    <span>Rancangan #{{ $session->session_number }} • Mode Bebas</span>
                </div>
            </div>
        </header>

        <!-- Alert Validasi / Proteksi Misi -->
        @if ($errors->has('mission_lock'))
            <div class="max-w-7xl w-full mx-auto px-6 md:px-8 pt-5">
                <div class="px-4 py-3 rounded-xl bg-amber-500/10 border border-amber-400/40 text-amber-200 text-xs md:text-sm flex items-center gap-2.5">
                    <span>🔒</span>
                    <span>{{ $errors->first('mission_lock') }}</span>
                </div>
            </div>
        @endif

        <!-- MAIN WORKSPACE MISI 2 (2 KOLOM) -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- PANEL KIRI (6 Kolom): PRATINJAU POSISI AKTOR DI PANGGUNG (BISA DIGESER BEBAS) -->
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
                        <!-- Header Pratinjau Panggung Depan & Badge Formasi Aktif -->
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4 z-10 relative">
                            <span class="text-xs font-medium text-slate-400">
                                Pratinjau Panggung Depan
                            </span>
                            <span id="stageFormationBadge"
                                  class="px-3.5 py-1 rounded-full bg-amber-400/15 border border-amber-400/50 text-[#f2c95c] text-xs font-semibold transition">
                                {{ $initialBadgeLabel }}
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
                            <div id="blockingStageGrid"
                                 class="relative flex-1 rounded-xl border border-slate-700/70 bg-[#0d1322]/75 overflow-hidden"
                                 style="background-image: linear-gradient(to right, rgba(148,163,184,0.08) 1px, transparent 1px), linear-gradient(to bottom, rgba(148,163,184,0.08) 1px, transparent 1px); background-size: 33.333% 33.333%;">

                                <!-- Garis SVG Menghubungkan 3 Aktor -->
                                <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 100 100" preserveAspectRatio="none">
                                    <polygon id="actorPolygon"
                                             points="{{ $initialA1X }},{{ $initialA1Y }} {{ $initialA2X }},{{ $initialA2Y }} {{ $initialA3X }},{{ $initialA3Y }}"
                                             fill="rgba(242, 201, 92, 0.06)"
                                             stroke="#f2c95c"
                                             stroke-width="0.65"
                                             stroke-dasharray="2,2" />
                                </svg>

                                <!-- AKTOR 1 (Dapat Digeser Bebas) -->
                                <div id="actorNode1"
                                     data-actor="1"
                                     style="left: {{ $initialA1X }}%; top: {{ $initialA1Y }}%;"
                                     class="actor-node absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center z-10 cursor-grab active:cursor-grabbing group">
                                    <div class="w-10 h-10 rounded-full bg-[#1a2438] border-2 border-[#f2c95c] shadow-[0_0_15px_rgba(242,201,92,0.3)] flex items-center justify-center text-amber-300 group-hover:scale-110 transition-transform">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                        </svg>
                                    </div>
                                    <span class="mt-1 px-2 py-0.5 rounded bg-slate-900/90 text-[10px] font-semibold text-amber-200 whitespace-nowrap">
                                        Aktor 1
                                    </span>
                                </div>

                                <!-- AKTOR 2 (Dapat Digeser Bebas) -->
                                <div id="actorNode2"
                                     data-actor="2"
                                     style="left: {{ $initialA2X }}%; top: {{ $initialA2Y }}%;"
                                     class="actor-node absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center z-10 cursor-grab active:cursor-grabbing group">
                                    <div class="w-10 h-10 rounded-full bg-[#1a2438] border-2 border-[#f2c95c] shadow-[0_0_15px_rgba(242,201,92,0.3)] flex items-center justify-center text-amber-300 group-hover:scale-110 transition-transform">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                        </svg>
                                    </div>
                                    <span class="mt-1 px-2 py-0.5 rounded bg-slate-900/90 text-[10px] font-semibold text-amber-200 whitespace-nowrap">
                                        Aktor 2
                                    </span>
                                </div>

                                <!-- AKTOR 3 (Dapat Digeser Bebas) -->
                                <div id="actorNode3"
                                     data-actor="3"
                                     style="left: {{ $initialA3X }}%; top: {{ $initialA3Y }}%;"
                                     class="actor-node absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center z-10 cursor-grab active:cursor-grabbing group">
                                    <div class="w-10 h-10 rounded-full bg-[#1a2438] border-2 border-[#f2c95c] shadow-[0_0_15px_rgba(242,201,92,0.3)] flex items-center justify-center text-amber-300 group-hover:scale-110 transition-transform">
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
                    <span>Pilih template huruf (A–H) di kanan sebagai titik awal, atau <strong class="text-slate-200">seret &amp; geser langsung ikon Aktor 1–3</strong> di atas panggung secara bebas.</span>
                </div>
            </section>

            <!-- PANEL KANAN (6 Kolom): BRIEF MISI 2, 8 TEMPLATE TATA LETAK (A-H) & KONFIRMASI KUSTOMISASI -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Judul Misi -->
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                        <h2 class="text-xs md:text-sm font-bold tracking-wider uppercase text-[#f2c95c]">
                            {{ $brief['title'] }}
                        </h2>
                    </div>

                    <!-- Teks Brief Skenario -->
                    <p class="text-xs md:text-sm text-slate-200 leading-relaxed mb-5">
                        {{ $brief['brief_text'] }}
                    </p>

                    <div class="flex items-center justify-between gap-2 mb-3">
                        <p class="text-xs font-semibold text-slate-400">
                            Pilih Template Tata Letak Posisi Aktor (A–H):
                        </p>
                        <span id="coordReadout" class="text-[11px] text-amber-300/90 font-medium">
                            A1({{ $initialA1X }}%,{{ $initialA1Y }}%) • A2({{ $initialA2X }}%,{{ $initialA2Y }}%) • A3({{ $initialA3X }}%,{{ $initialA3Y }}%)
                        </span>
                    </div>

                    <!-- Validasi Error Form -->
                    @if ($errors->any() && !$errors->has('mission_lock'))
                        <div class="mb-3 px-3.5 py-2.5 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Form Kustomisasi Opsi A-H + Drag Bebas -->
                    <form action="{{ route('siswa.misi2.submit') }}" method="POST" id="misi2Form">
                        @csrf
                        <input type="hidden" name="option" id="selectedOptionInput" value="{{ $initialSelected }}">
                        <input type="hidden" name="actor1_x" id="actor1XInput" value="{{ $initialA1X }}">
                        <input type="hidden" name="actor1_y" id="actor1YInput" value="{{ $initialA1Y }}">
                        <input type="hidden" name="actor2_x" id="actor2XInput" value="{{ $initialA2X }}">
                        <input type="hidden" name="actor2_y" id="actor2YInput" value="{{ $initialA2Y }}">
                        <input type="hidden" name="actor3_x" id="actor3XInput" value="{{ $initialA3X }}">
                        <input type="hidden" name="actor3_y" id="actor3YInput" value="{{ $initialA3Y }}">

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
                            @foreach ($presets as $code => $opt)
                                @php
                                    $isSelectedCard = ($initialSelected === $code);
                                @endphp
                                <button type="button"
                                    data-option="{{ $code }}"
                                    data-name="{{ $opt['name'] }}"
                                    data-badge="{{ $opt['badge_label'] }}"
                                    data-a1x="{{ $opt['actors'][0]['x'] }}"
                                    data-a1y="{{ $opt['actors'][0]['y'] }}"
                                    data-a2x="{{ $opt['actors'][1]['x'] }}"
                                    data-a2y="{{ $opt['actors'][1]['y'] }}"
                                    data-a3x="{{ $opt['actors'][2]['x'] }}"
                                    data-a3y="{{ $opt['actors'][2]['y'] }}"
                                    class="blocking-card rounded-xl p-3 border text-center transition flex flex-col items-center justify-between min-h-[104px] cursor-pointer
                                    {{ $isSelectedCard ? 'bg-[#1a2438] border-[#f2c95c] shadow-[0_0_18px_rgba(242,201,92,0.16)]' : 'bg-[#151e30] border-slate-800 hover:border-slate-600' }}">

                                    <!-- Mini Preview Diagram SVG di dalam Kartu -->
                                    <div class="w-14 h-12 rounded-lg bg-[#0d1322] border border-slate-800/90 flex items-center justify-center mb-2">
                                        <svg class="w-11 h-9" viewBox="0 0 100 100">
                                            <polygon points="{{ $opt['actors'][0]['x'] }},{{ $opt['actors'][0]['y'] }} {{ $opt['actors'][1]['x'] }},{{ $opt['actors'][1]['y'] }} {{ $opt['actors'][2]['x'] }},{{ $opt['actors'][2]['y'] }}"
                                                     fill="none" stroke="{{ $isSelectedCard ? '#f2c95c' : '#64748b' }}" stroke-width="3" stroke-dasharray="6,4" />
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

                        <!-- Nama Formasi Kustom Sutradara -->
                        <div class="mb-4">
                            <label for="formationNameInput" class="block text-[11px] font-semibold text-slate-400 mb-1.5">
                                Nama Formasi Blocking Rancanganmu (Dapat Diedit Bebas):
                            </label>
                            <input type="text"
                                   id="formationNameInput"
                                   name="formation_name"
                                   maxlength="80"
                                   value="{{ $initialFormationName }}"
                                   placeholder="Contoh: Formasi Segitiga Dialog Utama"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#151e30] border border-slate-700/80 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-[#f2c95c]">
                        </div>

                        <!-- Tombol Simpan Tata Letak Blocking (Selalu Bisa Diperbarui Siswa) -->
                        <button type="submit"
                            class="w-full py-3 px-5 rounded-xl bg-[#1c2840] hover:bg-[#243352] border border-amber-400/50 text-[#f2c95c] font-bold text-xs tracking-wider uppercase transition cursor-pointer mb-4">
                            {{ $savedAnswer ? 'Simpan Perubahan Tata Letak Aktor' : 'Simpan Tata Letak Aktor' }}
                        </button>
                    </form>

                    <!-- KOTAK STATUS PENYIMPANAN KUSTOMISASI (TANPA SKOR OTOMATIS) -->
                    @if ($savedAnswer)
                        <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/40 p-4 mb-4">
                            <div class="flex items-center gap-2 text-emerald-300 font-bold text-xs md:text-sm mb-1.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-400 text-slate-950 flex items-center justify-center text-[10px] font-extrabold">✓</span>
                                <span>{{ $savedAnswer['feedback_title'] ?? 'Tata Letak Blocking Tersimpan!' }}</span>
                            </div>
                            <p class="text-xs text-emerald-100/90 leading-relaxed">
                                {{ $savedAnswer['feedback_message'] ?? 'Komposisi posisi aktor berhasil disimpan ke portofolio rancanganmu.' }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- TOMBOL LANJUT KE MISI 3 (Aktif Setelah Blocking Disimpan) -->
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
                            <span>SIMPAN TATA LETAK UNTUK LANJUT KE MISI 3</span>
                        </button>
                    @endif
                </div>
            </section>

        </main>
    </div>

    <!-- MODAL PETUNJUK MISI 2 -->
    <div id="hintModal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="max-w-md w-full rounded-2xl bg-[#131c2e] border border-amber-400/40 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#f2c95c]">💡 Petunjuk Blocking Teater</h3>
                <button type="button" id="closeHintModal" class="text-slate-400 hover:text-white text-lg cursor-pointer">✕</button>
            </div>
            <div class="space-y-2.5 text-xs text-slate-300 leading-relaxed">
                <p>1. Dalam penyutradaraan panggung (<em>stage blocking</em>), perhatikan <strong>garis pandang penonton (sightline)</strong> agar aktor depan tidak menutupi aktor di belakang.</p>
                <p>2. Manfaatkan pembagian area <em>Upstage</em> (belakang), <em>Center</em> (tengah), dan <em>Downstage</em> (depan) untuk menciptakan kedalaman ruang visual.</p>
                <p>3. Kamu bebas memilih template <strong>A–H</strong> sebagai dasar lalu menggeser langsung titik <strong>Aktor 1, 2, dan 3</strong> di atas kanvas panggung.</p>
            </div>
            <button type="button" id="closeHintModalBtn"
                class="mt-5 w-full py-2.5 rounded-xl bg-[#f2c95c] text-slate-950 font-bold text-xs uppercase tracking-wider cursor-pointer">
                Mengerti
            </button>
        </div>
    </div>

    <!-- SCRIPT INTERAKTIF PRATINJAU & DRAG-DROP BEBAS POSISI AKTOR -->
    <script>
        const blockingCards = document.querySelectorAll('.blocking-card');
        const blockingStageGrid = document.getElementById('blockingStageGrid');
        const selectedOptionInput = document.getElementById('selectedOptionInput');
        const formationNameInput = document.getElementById('formationNameInput');
        const stageFormationBadge = document.getElementById('stageFormationBadge');
        const coordReadout = document.getElementById('coordReadout');
        const actorPolygon = document.getElementById('actorPolygon');

        const actorElements = {
            1: {
                node: document.getElementById('actorNode1'),
                xInput: document.getElementById('actor1XInput'),
                yInput: document.getElementById('actor1YInput'),
            },
            2: {
                node: document.getElementById('actorNode2'),
                xInput: document.getElementById('actor2XInput'),
                yInput: document.getElementById('actor2YInput'),
            },
            3: {
                node: document.getElementById('actorNode3'),
                xInput: document.getElementById('actor3XInput'),
                yInput: document.getElementById('actor3YInput'),
            },
        };

        function syncStageFromInputs() {
            const a1x = actorElements[1].xInput.value;
            const a1y = actorElements[1].yInput.value;
            const a2x = actorElements[2].xInput.value;
            const a2y = actorElements[2].yInput.value;
            const a3x = actorElements[3].xInput.value;
            const a3y = actorElements[3].yInput.value;

            actorElements[1].node.style.left = a1x + '%';
            actorElements[1].node.style.top = a1y + '%';
            actorElements[2].node.style.left = a2x + '%';
            actorElements[2].node.style.top = a2y + '%';
            actorElements[3].node.style.left = a3x + '%';
            actorElements[3].node.style.top = a3y + '%';

            actorPolygon.setAttribute('points', `${a1x},${a1y} ${a2x},${a2y} ${a3x},${a3y}`);
            coordReadout.textContent = `A1(${a1x}%,${a1y}%) • A2(${a2x}%,${a2y}%) • A3(${a3x}%,${a3y}%)`;
        }

        function setActiveCard(targetCard) {
            blockingCards.forEach(c => {
                const active = c === targetCard;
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

        blockingCards.forEach(card => {
            card.addEventListener('click', () => {
                selectedOptionInput.value = card.dataset.option;
                formationNameInput.value = card.dataset.name;
                stageFormationBadge.textContent = card.dataset.badge;

                actorElements[1].xInput.value = card.dataset.a1x;
                actorElements[1].yInput.value = card.dataset.a1y;
                actorElements[2].xInput.value = card.dataset.a2x;
                actorElements[2].yInput.value = card.dataset.a2y;
                actorElements[3].xInput.value = card.dataset.a3x;
                actorElements[3].yInput.value = card.dataset.a3y;

                setActiveCard(card);
                syncStageFromInputs();
            });
        });

        // Drag & Drop Bebas untuk Aktor 1, 2, dan 3
        let draggingActorId = null;

        [1, 2, 3].forEach(id => {
            actorElements[id].node.addEventListener('pointerdown', (e) => {
                draggingActorId = id;
                actorElements[id].node.setPointerCapture(e.pointerId);
            });
        });

        window.addEventListener('pointermove', (e) => {
            if (!draggingActorId) return;

            const rect = blockingStageGrid.getBoundingClientRect();
            let pctX = Math.round(((e.clientX - rect.left) / rect.width) * 100);
            let pctY = Math.round(((e.clientY - rect.top) / rect.height) * 100);

            pctX = Math.max(10, Math.min(90, pctX));
            pctY = Math.max(14, Math.min(88, pctY));

            actorElements[draggingActorId].xInput.value = pctX;
            actorElements[draggingActorId].yInput.value = pctY;

            selectedOptionInput.value = 'CUSTOM';
            if (!formationNameInput.value || ['Sejajar', 'Diagonal', 'Segitiga', 'Terbalik', 'Melingkar', 'Sisi Kiri', 'Formasi V', 'Asimetris'].includes(formationNameInput.value.trim())) {
                formationNameInput.value = 'Formasi Kustom Bebas';
            }
            stageFormationBadge.textContent = 'Kustom: ' + formationNameInput.value;

            setActiveCard(null);
            syncStageFromInputs();
        });

        window.addEventListener('pointerup', () => {
            draggingActorId = null;
        });

        formationNameInput.addEventListener('input', () => {
            const code = selectedOptionInput.value;
            const label = formationNameInput.value.trim() || 'Formasi Kustom';
            stageFormationBadge.textContent = code === 'CUSTOM' ? `Kustom: ${label}` : `Opsi ${code}: ${label}`;
        });

        // Sinkronisasi awal saat halaman dimuat
        syncStageFromInputs();

        // Kontrol Modal Petunjuk
        const hintModal = document.getElementById('hintModal');
        document.getElementById('openHintModal').addEventListener('click', () => hintModal.classList.remove('hidden'));
        document.getElementById('closeHintModal').addEventListener('click', () => hintModal.classList.add('hidden'));
        document.getElementById('closeHintModalBtn').addEventListener('click', () => hintModal.classList.add('hidden'));
    </script>
</body>
</html>
