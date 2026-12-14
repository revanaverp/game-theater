<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Misi 4: Menentukan Warna Lampu — Di Balik Tirai</title>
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
        $initialCode = old('option', $selectedCode ?? 'BIRU');
        $initialHex = old('custom_hex', $customHex ?? '#3b82f6');
        $initialMood = old('mood_label', $customMood ?? 'Malam / Melankolis');

        $a1 = $actors[0] ?? ['x' => 50, 'y' => 24];
        $a2 = $actors[1] ?? ['x' => 26, 'y' => 76];
        $a3 = $actors[2] ?? ['x' => 74, 'y' => 76];

        $activeFocusTarget = $focusTarget ?? 'ACTOR1';
        $targetCoords = [
            'ACTOR1' => $a1,
            'ACTOR2' => $a2,
            'ACTOR3' => $a3,
            'CENTER' => ['x' => 50, 'y' => 52],
        ];
        $focusCoord = $targetCoords[$activeFocusTarget] ?? $a1;

        $activePalette = $palettes[$initialCode] ?? $palettes['BIRU'];
        $topBadgeText = $savedAnswer['top_badge'] ?? $activePalette['top_badge'];
        $filterBadgeText = $savedAnswer['filter_badge'] ?? $activePalette['filter_badge'];
    @endphp

    <!-- SIDEBAR NAVIGASI KIRI (3 MENU UTAMA + LOGOUT) -->
    <aside class="w-full md:w-24 bg-[#0d1320] border-b md:border-b-0 md:border-r border-slate-800/80 flex md:flex-col items-center justify-between px-4 py-3 md:py-6 shrink-0 z-30">
        <a href="{{ route('siswa.dashboard') }}" class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-400/40 flex items-center justify-center text-amber-400 shadow-inner hover:bg-amber-500/20 transition" title="Dashboard">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5C4 4.67 4.67 4 5.5 4h13c.83 0 1.5.67 1.5 1.5v6.25c0 4.55-3.58 8.25-8 8.25s-8-3.7-8-8.25V5.5Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10h.01M15.5 10h.01M9 14.25c.85 1 1.9 1.5 3 1.5s2.15-.5 3-1.5"/>
            </svg>
        </a>

        <nav class="flex md:flex-col items-center gap-2 md:gap-5 md:my-auto">
            <a href="{{ route('siswa.dashboard') }}"
               class="flex flex-col items-center justify-center px-3 py-2 rounded-xl text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 text-[11px] text-center transition">
                <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('siswa.misi4') }}"
               class="relative flex flex-col items-center justify-center px-2.5 py-2 rounded-xl bg-amber-400/10 text-[#f2c95c] font-semibold text-[11px] text-center leading-tight transition">
                <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 0 1 0 .656l-5.603 3.113a.375.375 0 0 1-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112Z"/>
                </svg>
                <span>Misi 1–4</span>
            </a>

            <a href="{{ route('siswa.hasil') }}"
               class="flex flex-col items-center justify-center px-2.5 py-2 rounded-xl text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 text-[11px] text-center leading-tight transition">
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span>Hasil &amp;<br class="hidden md:inline"> Refleksi</span>
            </a>
        </nav>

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

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER BAR + STEPPER 4 MISI (TANPA SKOR OTOMATIS) -->
        <header class="min-h-[80px] bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('siswa.dashboard') }}" class="font-theater text-lg md:text-xl font-bold tracking-wider text-[#f2c95c]">
                DI BALIK TIRAI
            </a>

            <!-- Stepper 4 Misi -->
            <div class="flex items-center gap-2 md:gap-3 text-xs overflow-x-auto py-1">
                <a href="{{ route('siswa.misi1') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Ukuran Set</span>
                </a>

                <span class="w-5 h-[1px] bg-emerald-500/50 shrink-0"></span>

                <a href="{{ route('siswa.misi2') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Blocking Aktor</span>
                </a>

                <span class="w-5 h-[1px] bg-emerald-500/50 shrink-0"></span>

                <a href="{{ route('siswa.misi3') }}" class="flex items-center gap-2 shrink-0 text-emerald-300 hover:text-emerald-200 transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="font-medium">Jenis Lampu</span>
                </a>

                <span class="w-5 h-[1px] bg-emerald-500/50 shrink-0"></span>

                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-6 h-6 rounded-full bg-[#f2c95c] text-slate-950 font-bold flex items-center justify-center text-xs shadow">4</span>
                    <span class="font-semibold text-white">Warna Lampu</span>
                </div>
            </div>

            <!-- Kanan Header -->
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

        @if ($errors->has('mission_lock'))
            <div class="max-w-7xl w-full mx-auto px-6 md:px-8 pt-5">
                <div class="px-4 py-3 rounded-xl bg-amber-500/10 border border-amber-400/40 text-amber-200 text-xs md:text-sm flex items-center gap-2.5">
                    <span>🔒</span>
                    <span>{{ $errors->first('mission_lock') }}</span>
                </div>
            </div>
        @endif

        <!-- MAIN WORKSPACE MISI 4 (2 KOLOM) -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- PANEL KIRI (6 Kolom): PRATINJAU WARNA & SUASANA PENCAHAYAAN -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <!-- Tag STEAM & Badge Suasana Aktif -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#172236] border border-sky-500/30 text-sky-300 text-xs font-medium">
                            <span>⚗️</span> Science
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#172236] border border-rose-500/30 text-rose-300 text-xs font-medium">
                            <span>🎭</span> Arts
                        </span>
                    </div>

                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-lg bg-[#0d1422] border border-slate-700/80 text-slate-200 text-xs font-semibold">
                        <span id="topMoodDot" class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $initialHex }};"></span>
                        <span id="topMoodText">{{ $topBadgeText }}</span>
                    </div>
                </div>

                <!-- KANVAS PANGGUNG DENGAN FILTER WARNA LAMPU DINAMIS -->
                <div class="relative rounded-xl bg-[#090d16] border border-slate-800 overflow-hidden my-auto">
                    <!-- Tirai Merah Kiri & Kanan -->
                    <div class="pointer-events-none absolute top-0 bottom-7 left-0 w-6 bg-gradient-to-r from-[#6e1423] to-[#3b0710] z-20 shadow-lg"></div>
                    <div class="pointer-events-none absolute top-0 bottom-7 right-0 w-6 bg-gradient-to-l from-[#6e1423] to-[#3b0710] z-20 shadow-lg"></div>

                    <div class="px-9 py-5">
                        <!-- Header Pratinjau & Badge Filter Warna -->
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4 relative z-20">
                            <span class="text-xs font-medium text-slate-400">
                                Adegan Penutup (3 Aktor)
                            </span>
                            <span id="filterBadgePill"
                                  style="border-color: {{ $initialHex }}; color: {{ $initialHex }};"
                                  class="px-3.5 py-1 rounded-full bg-slate-900/90 border text-xs font-semibold transition">
                                {{ $filterBadgeText }}
                            </span>
                        </div>

                        <!-- Area Panggung + Beam Warna Dinamis + Aktor dari Misi 2 & Jenis Lampu dari Misi 3 -->
                        <div class="relative rounded-xl border border-slate-700/70 bg-[#0d1322]/90 min-h-[260px] overflow-hidden">

                            <!-- Rigging Bar Lampu Atas -->
                            <div class="absolute top-3 inset-x-6 h-1.5 bg-slate-700/80 rounded-full z-20 flex items-center justify-center">
                                <span id="lampHeadIndicator"
                                      style="background-color: {{ $initialHex }}; box-shadow: 0 0 18px {{ $initialHex }};"
                                      class="w-4 h-4 rounded-sm border-2 border-white transition"></span>
                            </div>

                            <!-- Panel Latar -->
                            <div class="absolute top-9 left-1/2 -translate-x-1/2 w-56 h-7 rounded-md border border-slate-700/80 bg-slate-800/40 z-0"></div>

                            <!-- Sorot Cahaya Berwarna (SVG) -->
                            <svg class="absolute inset-0 w-full h-full pointer-events-none z-10" viewBox="0 0 100 100" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="colorLightGrad" x1="0" y1="0" x2="0" y2="1">
                                        <stop id="gradStopTop" offset="0%" stop-color="{{ $initialHex }}" stop-opacity="0.55" />
                                        <stop id="gradStopMid" offset="55%" stop-color="{{ $initialHex }}" stop-opacity="0.25" />
                                        <stop id="gradStopBot" offset="100%" stop-color="{{ $initialHex }}" stop-opacity="0.06" />
                                    </linearGradient>
                                </defs>
                                @if ($lightMode === 'WASH')
                                    <polygon id="spotlightPolygon" points="10,6 90,6 98,98 2,98" fill="url(#colorLightGrad)" />
                                @else
                                    <polygon id="spotlightPolygon"
                                             points="48,6 52,6 {{ min(96, $focusCoord['x'] + 18) }},{{ min(96, $focusCoord['y'] + 18) }} {{ max(4, $focusCoord['x'] - 18) }},{{ min(96, $focusCoord['y'] + 18) }}"
                                             fill="url(#colorLightGrad)" />
                                @endif
                            </svg>

                            <!-- Aktor 1 -->
                            <div style="left: {{ $a1['x'] }}%; top: {{ $a1['y'] }}%;"
                                 data-actor-target="ACTOR1"
                                 data-x="{{ $a1['x'] }}"
                                 data-y="{{ $a1['y'] }}"
                                 class="stage-actor-btn absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center z-20 cursor-pointer">
                                <div id="actorGlowRing_ACTOR1"
                                     style="{{ $activeFocusTarget === 'ACTOR1' ? 'border-color: ' . $initialHex . '; box-shadow: 0 0 20px ' . $initialHex . ';' : '' }}"
                                     class="actor-ring w-10 h-10 rounded-full bg-[#1a2438] {{ $activeFocusTarget === 'ACTOR1' ? 'border-2 text-slate-100' : 'border border-slate-500 text-slate-300' }} flex items-center justify-center transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                    </svg>
                                </div>
                                <span class="mt-1 px-2.5 py-0.5 rounded bg-slate-900/90 border border-slate-700 text-[10px] font-semibold text-slate-200 whitespace-nowrap">
                                    Aktor Utama
                                </span>
                            </div>

                            <!-- Meja Props -->
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 flex items-center gap-1.5 z-10 opacity-70 pointer-events-none">
                                <span class="w-3.5 h-5 rounded bg-slate-700/80 border border-slate-600"></span>
                                <span class="w-14 h-5 rounded bg-slate-700/80 border border-slate-600"></span>
                                <span class="w-3.5 h-5 rounded bg-slate-700/80 border border-slate-600"></span>
                            </div>

                            <!-- Aktor 2 -->
                            <div style="left: {{ $a2['x'] }}%; top: {{ $a2['y'] }}%;"
                                 data-actor-target="ACTOR2"
                                 data-x="{{ $a2['x'] }}"
                                 data-y="{{ $a2['y'] }}"
                                 class="stage-actor-btn absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center z-20 cursor-pointer">
                                <div id="actorGlowRing_ACTOR2"
                                     style="{{ $activeFocusTarget === 'ACTOR2' ? 'border-color: ' . $initialHex . '; box-shadow: 0 0 20px ' . $initialHex . ';' : '' }}"
                                     class="actor-ring w-9 h-9 rounded-full bg-[#182235] {{ $activeFocusTarget === 'ACTOR2' ? 'border-2 text-slate-100' : 'border border-slate-500 text-slate-300' }} flex items-center justify-center transition">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                    </svg>
                                </div>
                                <span class="mt-1 text-[10px] font-medium {{ $activeFocusTarget === 'ACTOR2' ? 'text-slate-200 font-semibold' : 'text-slate-400' }} whitespace-nowrap">Aktor 2</span>
                            </div>

                            <!-- Aktor 3 -->
                            <div style="left: {{ $a3['x'] }}%; top: {{ $a3['y'] }}%;"
                                 data-actor-target="ACTOR3"
                                 data-x="{{ $a3['x'] }}"
                                 data-y="{{ $a3['y'] }}"
                                 class="stage-actor-btn absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center z-20 cursor-pointer">
                                <div id="actorGlowRing_ACTOR3"
                                     style="{{ $activeFocusTarget === 'ACTOR3' ? 'border-color: ' . $initialHex . '; box-shadow: 0 0 20px ' . $initialHex . ';' : '' }}"
                                     class="actor-ring w-9 h-9 rounded-full bg-[#182235] {{ $activeFocusTarget === 'ACTOR3' ? 'border-2 text-slate-100' : 'border border-slate-500 text-slate-300' }} flex items-center justify-center transition">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.03 0-9 1.52-9 4.5V21h18v-2.25c0-2.98-5.97-4.5-9-4.5Z"/>
                                    </svg>
                                </div>
                                <span class="mt-1 text-[10px] font-medium {{ $activeFocusTarget === 'ACTOR3' ? 'text-slate-200 font-semibold' : 'text-slate-400' }} whitespace-nowrap">Aktor 3</span>
                            </div>
                        </div>

                        <!-- Siluet Kursi Penonton -->
                        <div class="mt-3 flex items-center justify-center gap-3 opacity-35">
                            @for ($seat = 0; $seat < 7; $seat++)
                                <span class="w-9 h-3 rounded-t-full border-t border-x border-slate-500"></span>
                            @endfor
                        </div>
                    </div>

                    <!-- Lantai Panggung Kayu -->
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

            <!-- PANEL KANAN (6 Kolom): 5 PILIHAN PALET WARNA + CUSTOM COLOR PICKER & MOOD -->
            <section class="lg:col-span-6 rounded-2xl bg-[#111927] border border-slate-800/90 p-6 flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Judul Misi -->
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                        <h2 class="text-xs md:text-sm font-bold tracking-wider uppercase text-[#f2c95c]">
                            {{ $brief['title'] }}
                        </h2>
                    </div>

                    <!-- Deskripsi Skenario -->
                    <p class="text-xs md:text-sm text-slate-200 leading-relaxed mb-4">
                        {{ $brief['brief_text'] }}
                    </p>

                    @if ($errors->any() && !$errors->has('mission_lock'))
                        <div class="mb-3 px-3.5 py-2.5 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('siswa.misi4.submit') }}" method="POST" id="misi4Form">
                        @csrf
                        <input type="hidden" name="option" id="selectedColorCodeInput" value="{{ $initialCode }}">
                        <input type="hidden" name="focus_target" id="selectedFocusTargetInput" value="{{ $activeFocusTarget }}">

                        <!-- Daftar 5 Palet Warna Sesuai Referensi -->
                        <div class="space-y-2.5 mb-4">
                            @foreach ($palettes as $code => $item)
                                @php $isActiveColor = ($initialCode === $code); @endphp
                                <button type="button"
                                    data-code="{{ $code }}"
                                    data-name="{{ $item['name'] }}"
                                    data-mood="{{ $item['mood'] }}"
                                    data-hex="{{ $item['dot_hex'] }}"
                                    data-top-badge="{{ $item['top_badge'] }}"
                                    data-filter-badge="{{ $item['filter_badge'] }}"
                                    class="color-card w-full rounded-xl px-4 py-3 border text-left transition flex items-center justify-between cursor-pointer
                                    {{ $isActiveColor ? 'bg-[#1a2438] border-[#f2c95c] shadow-[0_0_18px_rgba(242,201,92,0.16)]' : 'bg-[#151e30] border-slate-800 hover:border-slate-600' }}">

                                    <div class="flex items-center gap-3">
                                        <span class="w-4 h-4 rounded-full shrink-0 shadow" style="background-color: {{ $item['dot_hex'] }};"></span>
                                        <span class="color-label text-xs md:text-sm font-semibold {{ $isActiveColor ? 'text-[#f2c95c]' : 'text-slate-200' }}">
                                            {{ $item['name'] }}
                                        </span>
                                    </div>

                                    <span class="color-radio w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-extrabold shrink-0
                                        {{ $isActiveColor ? 'bg-[#f2c95c] text-slate-950' : 'border border-slate-600 text-transparent' }}">
                                        ✓
                                    </span>
                                </button>
                            @endforeach
                        </div>

                        <!-- Kustomisasi Warna Bebas & Label Suasana Adegan -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 mb-4">
                            <div class="sm:col-span-4">
                                <label for="customHexInput" class="block text-[11px] font-semibold text-slate-400 mb-1.5">
                                    Warna Filter Bebas:
                                </label>
                                <div class="flex items-center gap-2 px-2.5 py-1.5 rounded-xl bg-[#151e30] border border-slate-700/80">
                                    <input type="color" name="custom_hex" id="customHexInput" value="{{ $initialHex }}"
                                           class="w-7 h-6 rounded bg-transparent border-0 cursor-pointer">
                                    <span id="hexCodeText" class="text-[11px] font-mono text-slate-300 uppercase">{{ $initialHex }}</span>
                                </div>
                            </div>

                            <div class="sm:col-span-8">
                                <label for="moodLabelInput" class="block text-[11px] font-semibold text-slate-400 mb-1.5">
                                    Suasana Dramatik yang Dibangun:
                                </label>
                                <input type="text" name="mood_label" id="moodLabelInput" maxlength="80"
                                       value="{{ $initialMood }}"
                                       placeholder="Contoh: Malam Sunyi & Melankolis"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-[#151e30] border border-slate-700/80 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-[#f2c95c]">
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-3 px-5 rounded-xl bg-[#1c2840] hover:bg-[#243352] border border-amber-400/50 text-[#f2c95c] font-bold text-xs tracking-wider uppercase transition cursor-pointer mb-4">
                            {{ $savedAnswer ? 'Simpan Perubahan Warna Lampu' : 'Simpan Pengaturan Warna Lampu' }}
                        </button>
                    </form>

                    <!-- Kotak Status Konfigurasi Tersimpan (Tanpa Skor Otomatis) -->
                    @if ($savedAnswer)
                        <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/40 p-4 mb-4">
                            <div class="flex items-center gap-2 text-emerald-300 font-bold text-xs md:text-sm mb-1.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-400 text-slate-950 flex items-center justify-center text-[10px] font-extrabold">✓</span>
                                <span>{{ $savedAnswer['feedback_title'] ?? 'Atmosfer Warna Pencahayaan Tersimpan!' }}</span>
                            </div>
                            <p class="text-xs text-emerald-100/90 leading-relaxed">
                                {{ $savedAnswer['feedback_message'] }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- TOMBOL SELESAIKAN MISI & LIHAT HASIL -->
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
                            <span>SIMPAN WARNA LAMPU UNTUK MELIHAT HASIL</span>
                        </button>
                    @endif
                </div>
            </section>
        </main>
    </div>

    <!-- MODAL PETUNJUK MISI 4 -->
    <div id="hintModal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="max-w-md w-full rounded-2xl bg-[#131c2e] border border-amber-400/40 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#f2c95c]">💡 Petunjuk Warna Cahaya</h3>
                <button type="button" id="closeHintModal" class="text-slate-400 hover:text-white text-lg cursor-pointer">✕</button>
            </div>
            <div class="space-y-2.5 text-xs text-slate-300 leading-relaxed">
                <p>1. <strong>Biru:</strong> Memberi kesan malam hari dan ketenangan.</p>
                <p>2. <strong>Merah:</strong> Membangun ketegangan dramatik atau konflik emosional.</p>
                <p>3. <strong>Kuning:</strong> Menghadirkan kehangatan cahaya panggung.</p>
                <p>4. Kamu juga dapat memilih warna filter kustom melalui pemilih warna di panel kanan.</p>
            </div>
            <button type="button" id="closeHintModalBtn"
                class="mt-5 w-full py-2.5 rounded-xl bg-[#f2c95c] text-slate-950 font-bold text-xs uppercase tracking-wider cursor-pointer">
                Mengerti
            </button>
        </div>
    </div>

    <script>
        const colorCards = document.querySelectorAll('.color-card');
        const selectedColorCodeInput = document.getElementById('selectedColorCodeInput');
        const selectedFocusTargetInput = document.getElementById('selectedFocusTargetInput');
        const customHexInput = document.getElementById('customHexInput');
        const hexCodeText = document.getElementById('hexCodeText');
        const moodLabelInput = document.getElementById('moodLabelInput');

        const topMoodDot = document.getElementById('topMoodDot');
        const topMoodText = document.getElementById('topMoodText');
        const filterBadgePill = document.getElementById('filterBadgePill');
        const lampHeadIndicator = document.getElementById('lampHeadIndicator');
        const spotlightPolygon = document.getElementById('spotlightPolygon');
        const stageActorBtns = document.querySelectorAll('.stage-actor-btn');
        const gradStopTop = document.getElementById('gradStopTop');
        const gradStopMid = document.getElementById('gradStopMid');
        const gradStopBot = document.getElementById('gradStopBot');

        const lightMode = @json($lightMode ?? 'SPOTLIGHT');
        let currentFocusTarget = selectedFocusTargetInput.value || 'ACTOR1';
        let currentHex = customHexInput.value || '#3b82f6';

        function applyActorFocus(targetKey, hex) {
            currentFocusTarget = targetKey;
            selectedFocusTargetInput.value = targetKey;

            stageActorBtns.forEach(btn => {
                const isTarget = btn.dataset.actorTarget === targetKey;
                const ring = btn.querySelector('.actor-ring');
                if (!ring) return;

                if (isTarget) {
                    ring.style.borderColor = hex;
                    ring.style.boxShadow = `0 0 20px ${hex}`;
                    ring.classList.remove('border', 'border-slate-500', 'text-slate-300');
                    ring.classList.add('border-2', 'text-slate-100');
                } else {
                    ring.style.borderColor = '';
                    ring.style.boxShadow = '';
                    ring.classList.remove('border-2', 'text-slate-100');
                    ring.classList.add('border', 'border-slate-500', 'text-slate-300');
                }
            });

            if (spotlightPolygon && lightMode !== 'WASH') {
                const activeBtn = document.querySelector(`.stage-actor-btn[data-actor-target="${targetKey}"]`);
                const fx = activeBtn ? parseFloat(activeBtn.dataset.x) : 50;
                const fy = activeBtn ? parseFloat(activeBtn.dataset.y) : 24;
                const leftX = Math.max(4, fx - 18);
                const rightX = Math.min(96, fx + 18);
                const bottomY = Math.min(96, fy + 18);
                spotlightPolygon.setAttribute('points', `48,6 52,6 ${rightX},${bottomY} ${leftX},${bottomY}`);
            }
        }

        function applyStageColor(hex, topBadge, filterBadge) {
            currentHex = hex;
            topMoodDot.style.backgroundColor = hex;
            topMoodText.textContent = topBadge;
            filterBadgePill.textContent = filterBadge;
            filterBadgePill.style.borderColor = hex;
            filterBadgePill.style.color = hex;

            lampHeadIndicator.style.backgroundColor = hex;
            lampHeadIndicator.style.boxShadow = `0 0 18px ${hex}`;

            gradStopTop.setAttribute('stop-color', hex);
            gradStopMid.setAttribute('stop-color', hex);
            gradStopBot.setAttribute('stop-color', hex);
            hexCodeText.textContent = hex;

            applyActorFocus(currentFocusTarget, hex);
        }

        stageActorBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                applyActorFocus(btn.dataset.actorTarget, currentHex);
            });
        });

        function highlightCard(targetCard) {
            colorCards.forEach(c => {
                const active = c === targetCard;
                c.classList.toggle('bg-[#1a2438]', active);
                c.classList.toggle('border-[#f2c95c]', active);
                c.classList.toggle('shadow-[0_0_18px_rgba(242,201,92,0.16)]', active);
                c.classList.toggle('bg-[#151e30]', !active);
                c.classList.toggle('border-slate-800', !active);

                const label = c.querySelector('.color-label');
                const radio = c.querySelector('.color-radio');
                label.className = active
                    ? 'color-label text-xs md:text-sm font-semibold text-[#f2c95c]'
                    : 'color-label text-xs md:text-sm font-semibold text-slate-200';
                radio.className = active
                    ? 'color-radio w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-extrabold shrink-0 bg-[#f2c95c] text-slate-950'
                    : 'color-radio w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-extrabold shrink-0 border border-slate-600 text-transparent';
            });
        }

        colorCards.forEach(card => {
            card.addEventListener('click', () => {
                selectedColorCodeInput.value = card.dataset.code;
                customHexInput.value = card.dataset.hex;
                moodLabelInput.value = card.dataset.mood;

                highlightCard(card);
                applyStageColor(card.dataset.hex, card.dataset.topBadge, card.dataset.filterBadge);
            });
        });

        customHexInput.addEventListener('input', () => {
            selectedColorCodeInput.value = 'CUSTOM';
            highlightCard(null);
            const hex = customHexInput.value;
            const mood = moodLabelInput.value.trim() || 'Atmosfer Kustom';
            applyStageColor(hex, `Suasana Aktif: ${mood} (${hex.toUpperCase()})`, `Filter: ${hex.toUpperCase()} (${mood})`);
        });

        moodLabelInput.addEventListener('input', () => {
            const hex = customHexInput.value;
            const mood = moodLabelInput.value.trim() || 'Atmosfer Adegan';
            topMoodText.textContent = `Suasana Aktif: ${mood}`;
            filterBadgePill.textContent = `Filter: ${mood}`;
        });

        applyActorFocus(currentFocusTarget, currentHex);

        const hintModal = document.getElementById('hintModal');
        document.getElementById('openHintModal').addEventListener('click', () => hintModal.classList.remove('hidden'));
        document.getElementById('closeHintModal').addEventListener('click', () => hintModal.classList.add('hidden'));
        document.getElementById('closeHintModalBtn').addEventListener('click', () => hintModal.classList.add('hidden'));
    </script>
</body>
</html>
```[cite: 1, 2]
