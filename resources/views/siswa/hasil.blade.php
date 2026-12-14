<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Karya Panggung &amp; Refleksi &mdash; Di Balik Tirai</title>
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

    <!-- SIDEBAR SISWA -->
    @include('siswa.partials.sidebar', ['activeMenu' => 'hasil'])

    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER -->
        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1.5">
                <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-white">
                    DI BALIK TIRAI &mdash; HASIL PANGGUNG
                </h1>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#151e30] border border-slate-700/80 text-xs text-slate-200">
                        <span class="text-[#f2c95c]">&#128161;</span>
                        <span>Hasil Rancangan</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#151e30] border border-amber-400/40 text-[#f2c95c] text-xs font-semibold">
                        <span>&#10024; Rancangan #{{ $session->session_number }} &bull; Mode Bebas</span>
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (!is_null($session->teacher_score))
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-xs font-bold">
                        Nilai Guru: {{ $session->teacher_score }} / 100
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-amber-400/10 border border-amber-400/35 text-[#f2c95c] text-xs font-semibold">
                        Menunggu Penilaian Guru
                    </span>
                @endif

                <a href="{{ route('siswa.refleksi') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 text-xs font-bold uppercase tracking-wider shadow transition">
                    <span>{{ $hasReflection ? 'Lihat Refleksi STEAM' : 'Isi Refleksi STEAM' }}</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </header>

        <!-- MAIN WORKSPACE -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            @if (session('status'))
                <div class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/35 text-emerald-300 text-xs md:text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs md:text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @php
                $rawActors = $stagePreview['actors'] ?? [
                    ['x' => 50, 'y' => 62],
                    ['x' => 26, 'y' => 36],
                    ['x' => 74, 'y' => 36],
                ];

                $clampActor = static function (array $pt, array $fallback): array {
                    $rawX = (float) ($pt['x'] ?? $fallback['x']);
                    $rawY = (float) ($pt['y'] ?? $fallback['y']);
                    $x = max(18, min(82, (int) round($rawX)));
                    $y = max(24, min(64, (int) round($rawY)));
                    return ['x' => $x, 'y' => $y];
                };

                $a1 = $clampActor($rawActors[0] ?? [], ['x' => 50, 'y' => 62]);
                $a2 = $clampActor($rawActors[1] ?? [], ['x' => 26, 'y' => 36]);
                $a3 = $clampActor($rawActors[2] ?? [], ['x' => 74, 'y' => 36]);

                $focusKey = strtoupper((string) ($stagePreview['focus_target'] ?? 'ACTOR1'));
                $aimPoint = match ($focusKey) {
                    'ACTOR2' => $a2,
                    'ACTOR3' => $a3,
                    'CENTER' => ['x' => 50, 'y' => 45],
                    default  => $a1,
                };
                $aimX = max(18, min(82, (int) $aimPoint['x']));
                $aimY = max(24, min(64, (int) $aimPoint['y']));

                $isWash = strtoupper((string) ($stagePreview['light_mode'] ?? 'SPOTLIGHT')) === 'WASH';
                $intensity = max(25, min(100, (int) ($stagePreview['intensity'] ?? 100)));
                $intensityOpacity = max(0.45, min(1.0, $intensity / 100));

                $hex = $stagePreview['dot_hex'] ?? '#22c55e';
                $beamTop = $stagePreview['beam_rgba_top'] ?? 'rgba(34, 197, 94, 0.58)';
                $beamMid = $stagePreview['beam_rgba_mid'] ?? 'rgba(34, 197, 94, 0.28)';
                $beamBot = $stagePreview['beam_rgba_bot'] ?? 'rgba(34, 197, 94, 0.06)';
                $glow = $stagePreview['glow_rgba'] ?? 'rgba(34, 197, 94, 0.65)';

                $setName = $stagePreview['set_name'] ?? 'Ruang Tamu Klasik';
                $setDimension = $stagePreview['set_dimension'] ?? '6m x 4m (24 m²)';
                $setPercent = (int) ($stagePreview['set_percent'] ?? 40);
                $colorName = $stagePreview['color_name'] ?? 'Hijau';
                $mood = $stagePreview['mood'] ?? 'Alami / Eksperimental';

                $railX = $isWash ? 50 : $aimX;
                $coneTopXLeft = max(10, $railX - 4);
                $coneTopXRight = min(90, $railX + 4);
                $coneTopY = 7;
                $coneBotY = min(88, $aimY + 18);
                $coneLeftX = max(8, $aimX - 20);
                $coneRightX = min(92, $aimX + 20);
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- PANEL KIRI: KARTU PANGGUNG ALA MISI 4 (7 col) -->
                <div class="lg:col-span-7 rounded-2xl bg-[#111827] border border-slate-800/90 p-5 md:p-6 shadow-2xl space-y-4">

                    <!-- Tag STEAM & Suasana Aktif -->
                    <div class="space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-400/30 text-sky-300 text-xs font-semibold">
                                &#127891; Science
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-500/10 border border-rose-400/30 text-rose-300 text-xs font-semibold">
                                &#127917; Arts
                            </span>
                        </div>

                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#0c1220] border border-slate-700/80 text-xs text-slate-200">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $hex }};"></span>
                            <span>Suasana Aktif: <strong>{{ $mood }} ({{ $colorName }})</strong></span>
                        </div>
                    </div>

                    <!-- Bingkai Panggung Bertirai Merah Samping -->
                    <div class="relative rounded-2xl overflow-hidden border border-slate-800 bg-[#0a0f1c] px-5 md:px-7 py-5">
                        <!-- Tirai Kiri & Kanan -->
                        <div class="pointer-events-none absolute inset-y-0 left-0 w-4 md:w-5 z-20"
                             style="background: linear-gradient(90deg, #6b1423 0%, #3d0a13 100%); border-right: 1px solid rgba(127, 29, 29, 0.5);"></div>
                        <div class="pointer-events-none absolute inset-y-0 right-0 w-4 md:w-5 z-20"
                             style="background: linear-gradient(270deg, #6b1423 0%, #3d0a13 100%); border-left: 1px solid rgba(127, 29, 29, 0.5);"></div>

                        <div class="relative z-10 space-y-3">
                            <p class="text-sm font-semibold text-white leading-snug">
                                Rancangan Penutup (3 Aktor) &bull; <span class="text-slate-300 font-normal">{{ $setName }} ({{ $setDimension }})</span>
                            </p>

                            <!-- Pill Filter / Pencahayaan Aktif -->
                            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-semibold border"
                                 style="background-color: #0b1915; border-color: {{ $hex }}; color: #86efac;">
                                <span>Filter: {{ $colorName }} ({{ $mood }}) &bull; {{ $stagePreview['light_title'] }} {{ $intensity }}%</span>
                            </div>

                            <!-- Area Panggung Utama -->
                            <div class="relative w-full rounded-xl border border-slate-700/80 bg-[#0b101d] overflow-hidden"
                                 style="height: 325px;">

                                <!-- Bar Rail / Lampu Atas + Indikator Kotak Fokus -->
                                <div class="relative z-20 mx-5 mt-4 h-1.5 rounded-full bg-slate-800/90">
                                    <div class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-4 h-4 rounded border-2 border-white shadow"
                                         style="left: {{ $railX }}%; background-color: {{ $hex }}; box-shadow: 0 0 12px {{ $hex }};"></div>
                                </div>

                                <!-- Garis Blocking Aktor -->
                                <svg viewBox="0 0 100 100" preserveAspectRatio="none"
                                     class="absolute inset-0 w-full h-full pointer-events-none z-10">
                                    <polygon points="{{ $a1['x'] }},{{ $a1['y'] }} {{ $a2['x'] }},{{ $a2['y'] }} {{ $a3['x'] }},{{ $a3['y'] }}"
                                             fill="none" stroke="rgba(148, 163, 184, 0.35)" stroke-width="0.7" stroke-dasharray="2.2,2.2" />
                                </svg>

                                <!-- Kerucut Cahaya (Spotlight dari Rail ke Target / Wash Luas) -->
                                <svg viewBox="0 0 100 100" preserveAspectRatio="none"
                                     class="absolute inset-0 w-full h-full pointer-events-none z-20"
                                     style="opacity: {{ $intensityOpacity }};">
                                    <defs>
                                        <linearGradient id="resultStageBeamMisi4" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="{{ $beamTop }}" />
                                            <stop offset="65%" stop-color="{{ $beamMid }}" />
                                            <stop offset="100%" stop-color="{{ $beamBot }}" />
                                        </linearGradient>
                                    </defs>
                                    @if (!$isWash)
                                        <polygon points="{{ $coneTopXLeft }},{{ $coneTopY }} {{ $coneTopXRight }},{{ $coneTopY }} {{ $coneRightX }},{{ $coneBotY }} {{ $coneLeftX }},{{ $coneBotY }}"
                                                 fill="url(#resultStageBeamMisi4)" />
                                    @else
                                        <polygon points="10,7 90,7 96,90 4,90"
                                                 fill="url(#resultStageBeamMisi4)" />
                                    @endif
                                </svg>

                                <!-- Pendar Glow di Sekitar Target Fokus -->
                                <div class="absolute -translate-x-1/2 -translate-y-1/2 rounded-full blur-xl pointer-events-none z-20"
                                     style="opacity: {{ $intensityOpacity }}; left: {{ $aimX }}%; top: {{ $aimY }}%; width: {{ !$isWash ? '125px' : '220px' }}; height: {{ !$isWash ? '125px' : '160px' }}; background: {{ $glow }};"></div>

                                <!-- 3 Aktor dengan Label Nama di Bawahnya -->
                                @php
                                    $actorItems = [
                                        ['key' => 'ACTOR1', 'label' => 'Aktor Utama', 'coord' => $a1],
                                        ['key' => 'ACTOR2', 'label' => 'Aktor 2', 'coord' => $a2],
                                        ['key' => 'ACTOR3', 'label' => 'Aktor 3', 'coord' => $a3],
                                    ];
                                @endphp
                                @foreach ($actorItems as $actor)
                                    @php
                                        $isHighlighted = $isWash || ($focusKey === $actor['key']);
                                    @endphp
                                    <div class="absolute -translate-x-1/2 -translate-y-1/2 z-30 flex flex-col items-center gap-1.5"
                                         style="left: {{ $actor['coord']['x'] }}%; top: {{ $actor['coord']['y'] }}%;">
                                        <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition"
                                             style="{{ $isHighlighted ? 'background-color: #0b1915; border-color: '.$hex.'; color: #ffffff; box-shadow: 0 0 20px '.$glow.';' : 'background-color: #111827; border-color: #475569; color: #cbd5e1;' }}">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-4.14 0-7.5 2.13-7.5 4.75v.75h15V19c0-2.62-3.36-4.75-7.5-4.75Z"/>
                                            </svg>
                                        </div>
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium whitespace-nowrap {{ $isHighlighted ? 'text-white font-semibold' : 'bg-[#151e30]/90 border border-slate-700/80 text-slate-300' }}">
                                            {{ $actor['label'] }}
                                        </span>
                                    </div>
                                @endforeach

                                <!-- Badge Informasi Set di Kiri Bawah Area Panggung -->
                                <div class="absolute left-3 bottom-3 z-20 pointer-events-none">
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#111827]/90 border border-slate-700/70 text-[11px] text-slate-300">
                                        <span>Set:</span>
                                        <strong class="text-[#f2c95c]">{{ $setName }}</strong>
                                        <span>&bull; {{ $setDimension }} ({{ $setPercent }}%)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (!is_null($session->teacher_score) || !empty($session->teacher_feedback))
                        <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/30 p-4 space-y-1">
                            <p class="text-xs font-bold text-emerald-300">
                                Penilaian Guru: {{ $session->teacher_score ?? '-' }} / 100
                            </p>
                            @if (!empty($session->teacher_feedback))
                                <p class="text-xs text-slate-200">&ldquo;{{ $session->teacher_feedback }}&rdquo;</p>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- PANEL KANAN: RINGKASAN KEPUTUSAN MISI 1–4 & AKSI REFLEKSI (5 col) -->
                <div class="lg:col-span-5 space-y-4">
                    @foreach ($missionSummary as $item)
                        <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#f2c95c]">{{ $item['title'] }}</span>
                                <span class="px-2 py-0.5 rounded bg-slate-800 text-[10px] text-slate-300">{{ $item['steam_tag'] }}</span>
                            </div>
                            <p class="text-sm font-semibold text-white">{{ $item['choice_summary'] }}</p>
                            <p class="text-xs text-slate-400">{{ $item['detail_note'] }}</p>
                        </div>
                    @endforeach

                    <div class="rounded-2xl bg-[#111927] border border-amber-400/25 p-5 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#f2c95c]">Tahap Refleksi STEAM</p>
                            <p class="text-xs text-slate-300 mt-1">
                                {{ $hasReflection ? 'Refleksi penyutradaraan kamu sudah terkirim ke guru.' : 'Lengkapi refleksi Misi 1–4 agar dapat ditinjau guru.' }}
                            </p>
                        </div>

                        <a href="{{ route('siswa.refleksi') }}"
                           class="px-4 py-2.5 rounded-xl bg-amber-400/15 hover:bg-amber-400/25 border border-amber-400/40 text-[#f2c95c] text-xs font-bold transition">
                            {{ $hasReflection ? 'Buka Refleksi' : 'Tulis Refleksi' }} &rarr;
                        </a>
                    </div>
                </div>

            </div>

        </main>
    </div>

</body>
</html>
