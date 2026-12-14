<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Permainan &amp; Penilaian Guru &mdash; Di Balik Tirai</title>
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

    @include('guru.partials.sidebar', ['activeMenu' => 'hasil'])

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-white">
                    HASIL PERMAINAN &amp; PENILAIAN KARYA SISWA
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Tinjau rancangan panggung gabungan Misi 1–4 serta refleksi siswa, lalu berikan nilai &amp; catatan evaluasi.
                </p>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-400/10 border border-amber-400/35 text-[#f2c95c] text-xs font-semibold">
                <span>Guru: {{ Auth::user()->name }}</span>
            </div>
        </header>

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

            <!-- FILTER KELAS & STATUS -->
            <form method="GET" action="{{ route('guru.hasil.index') }}"
                  class="rounded-2xl bg-[#111927] border border-slate-800/90 p-4 flex flex-wrap items-center gap-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama atau username siswa..."
                       class="px-3.5 py-2 rounded-xl bg-[#0b101b] border border-slate-700 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-400">

                <select name="kelas"
                        class="px-3.5 py-2 rounded-xl bg-[#0b101b] border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes ?? [] as $cls)
                        <option value="{{ $cls }}" {{ request('kelas') === $cls ? 'selected' : '' }}>{{ $cls }}</option>
                    @endforeach
                </select>

                <select name="status_nilai"
                        class="px-3.5 py-2 rounded-xl bg-[#0b101b] border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-amber-400">
                    <option value="">Semua Status Penilaian</option>
                    <option value="ungraded" {{ request('status_nilai') === 'ungraded' ? 'selected' : '' }}>Belum Dinilai Guru</option>
                    <option value="graded" {{ request('status_nilai') === 'graded' ? 'selected' : '' }}>Sudah Dinilai Guru</option>
                </select>

                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-amber-400/15 hover:bg-amber-400/25 border border-amber-400/40 text-[#f2c95c] text-xs font-bold transition cursor-pointer">
                    Terapkan Filter
                </button>
                <a href="{{ route('guru.hasil.index') }}"
                   class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">
                    Reset
                </a>
            </form>

            <!-- DAFTAR SESI KARYA SISWA -->
            <div class="space-y-5">
                @forelse ($sessions as $s)
                    @php
                        $progressByMission = $s->missionProgresses->keyBy('mission_number');
                        $m1 = is_array($progressByMission->get(1)?->answer_data) ? $progressByMission->get(1)->answer_data : [];
                        $m2 = is_array($progressByMission->get(2)?->answer_data) ? $progressByMission->get(2)->answer_data : [];
                        $m3 = is_array($progressByMission->get(3)?->answer_data) ? $progressByMission->get(3)->answer_data : [];
                        $m4 = is_array($progressByMission->get(4)?->answer_data) ? $progressByMission->get(4)->answer_data : [];

                        $clampCoord = static function ($pt, array $fallback): array {
                            if (!is_array($pt)) {
                                return $fallback;
                            }
                            $x = max(18, min(82, (int) round((float) ($pt['x'] ?? $fallback['x']))));
                            $y = max(24, min(64, (int) round((float) ($pt['y'] ?? $fallback['y']))));
                            return ['x' => $x, 'y' => $y];
                        };

                        $rawActors = is_array($m2['actors'] ?? null) ? $m2['actors'] : [];
                        $a1 = $clampCoord($rawActors[0] ?? null, ['x' => 50, 'y' => 62]);
                        $a2 = $clampCoord($rawActors[1] ?? null, ['x' => 26, 'y' => 36]);
                        $a3 = $clampCoord($rawActors[2] ?? null, ['x' => 74, 'y' => 36]);

                        $focusKey = strtoupper((string) ($m3['focus_target'] ?? 'ACTOR1'));
                        $aimPoint = match ($focusKey) {
                            'ACTOR2' => $a2,
                            'ACTOR3' => $a3,
                            'CENTER' => ['x' => 50, 'y' => 45],
                            default  => $a1,
                        };
                        $aimX = max(18, min(82, (int) $aimPoint['x']));
                        $aimY = max(24, min(64, (int) $aimPoint['y']));

                        $lampMode = strtoupper((string) ($m3['selected_option'] ?? 'SPOTLIGHT'));
                        $isWash = $lampMode === 'WASH';
                        $intensity = max(25, min(100, (int) ($m3['intensity'] ?? 80)));
                        $intensityOpacity = max(0.45, min(1.0, $intensity / 100));

                        $hex = $m4['dot_hex'] ?? ($m4['color_hex'] ?? '#22c55e');
                        $cleanHex = ltrim((string) $hex, '#');
                        if (strlen($cleanHex) !== 6 || !ctype_xdigit($cleanHex)) {
                            $cleanHex = '22c55e';
                        }
                        $r = hexdec(substr($cleanHex, 0, 2));
                        $g = hexdec(substr($cleanHex, 2, 2));
                        $b = hexdec(substr($cleanHex, 4, 2));

                        $colorName = $m4['color_name'] ?? 'Hijau';
                        $mood = $m4['mood'] ?? 'Suasana Panggung';
                        $beamTop = $m4['beam_rgba_top'] ?? "rgba({$r}, {$g}, {$b}, 0.58)";
                        $beamMid = $m4['beam_rgba_mid'] ?? "rgba({$r}, {$g}, {$b}, 0.28)";
                        $beamBot = $m4['beam_rgba_bot'] ?? "rgba({$r}, {$g}, {$b}, 0.06)";
                        $glow = $m4['glow_rgba'] ?? "rgba({$r}, {$g}, {$b}, 0.65)";

                        $setName = $m1['option_name'] ?? 'Set Panggung';
                        $setDimension = $m1['dimension'] ?? '6m x 4m';
                        $setPercent = (int) ($m1['set_percent'] ?? 40);

                        $railX = $isWash ? 50 : $aimX;
                        $coneTopXLeft = max(10, $railX - 4);
                        $coneTopXRight = min(90, $railX + 4);
                        $coneTopY = 7;
                        $coneBotY = min(88, $aimY + 18);
                        $coneLeftX = max(8, $aimX - 20);
                        $coneRightX = min(92, $aimX + 20);

                        $completedMissionsCount = $s->missionProgresses->where('status', 'completed')->count();
                        $reflection = $s->reflection ?? null;
                    @endphp

                    <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-5 md:p-6 shadow-xl space-y-5">
                        <!-- HEADER KARTU SISWA -->
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800/80 pb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-amber-400/15 border border-amber-400/40 text-[#f2c95c] font-bold text-sm flex items-center justify-center">
                                    {{ strtoupper(substr($s->user->name ?? 'S', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-white">{{ $s->user->name ?? 'Siswa' }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full bg-slate-800 text-[11px] text-slate-300">
                                            {{ $s->user->kelas ?? 'Tanpa Kelas' }}
                                        </span>
                                        <span class="px-2.5 py-0.5 rounded-full bg-amber-400/10 border border-amber-400/30 text-[11px] font-semibold text-[#f2c95c]">
                                            Rancangan #{{ $s->session_number }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        @if (!empty($s->user->username))&#64;{{ $s->user->username }} &bull; @endif
                                        Diperbarui {{ optional($s->updated_at)->format('d M Y H:i') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-slate-800 border border-slate-700 text-xs text-slate-200">
                                    {{ $completedMissionsCount }}/4 Tahap Selesai
                                </span>
                                @if (!is_null($s->teacher_score))
                                    <span class="px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-xs font-bold">
                                        Nilai: {{ $s->teacher_score }} / 100
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs font-semibold">
                                        Belum Dinilai
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- GRID 3 KOLOM: VISUAL PANGGUNG + RINCIAN MISI + FORM PENILAIAN GURU -->
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                            <!-- VISUAL PANGGUNG GABUNGAN (4 col) -->
                            <div class="lg:col-span-4 space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-200">Visual Panggung Gabungan</span>
                                    <span class="inline-flex items-center gap-1.5 text-slate-300">
                                        <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $hex }};"></span>
                                        {{ $colorName }}
                                    </span>
                                </div>

                                <div class="relative rounded-xl overflow-hidden border border-slate-700/80 bg-[#0a0f1c] p-3">
                                    <!-- Tirai Samping -->
                                    <div class="pointer-events-none absolute inset-y-0 left-0 w-3 z-20"
                                         style="background: linear-gradient(90deg, #6b1423 0%, #3d0a13 100%);"></div>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 w-3 z-20"
                                         style="background: linear-gradient(270deg, #6b1423 0%, #3d0a13 100%);"></div>

                                    <div class="relative z-10 rounded-lg border border-slate-700/70 bg-[#0b101d] overflow-hidden"
                                         style="height: 225px;">
                                        <!-- Rail Lampu Atas -->
                                        <div class="relative z-20 mx-4 mt-3 h-1 rounded-full bg-slate-800">
                                            <div class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-3 h-3 rounded-sm border border-white"
                                                 style="left: {{ $railX }}%; background-color: {{ $hex }}; box-shadow: 0 0 10px {{ $hex }};"></div>
                                        </div>

                                        <!-- Garis Blocking Aktor -->
                                        <svg viewBox="0 0 100 100" preserveAspectRatio="none"
                                             class="absolute inset-0 w-full h-full pointer-events-none z-10">
                                            <polygon points="{{ $a1['x'] }},{{ $a1['y'] }} {{ $a2['x'] }},{{ $a2['y'] }} {{ $a3['x'] }},{{ $a3['y'] }}"
                                                     fill="none" stroke="rgba(148, 163, 184, 0.35)" stroke-width="0.8" stroke-dasharray="2.2,2.2" />
                                        </svg>

                                        <!-- Kerucut Cahaya -->
                                        <svg viewBox="0 0 100 100" preserveAspectRatio="none"
                                             class="absolute inset-0 w-full h-full pointer-events-none z-20"
                                             style="opacity: {{ $intensityOpacity }};">
                                            <defs>
                                                <linearGradient id="guruBeamGrad{{ $s->id }}" x1="0" y1="0" x2="0" y2="1">
                                                    <stop offset="0%" stop-color="{{ $beamTop }}" />
                                                    <stop offset="65%" stop-color="{{ $beamMid }}" />
                                                    <stop offset="100%" stop-color="{{ $beamBot }}" />
                                                </linearGradient>
                                            </defs>
                                            @if (!$isWash)
                                                <polygon points="{{ $coneTopXLeft }},{{ $coneTopY }} {{ $coneTopXRight }},{{ $coneTopY }} {{ $coneRightX }},{{ $coneBotY }} {{ $coneLeftX }},{{ $coneBotY }}"
                                                         fill="url(#guruBeamGrad{{ $s->id }})" />
                                            @else
                                                <polygon points="10,7 90,7 96,90 4,90"
                                                         fill="url(#guruBeamGrad{{ $s->id }})" />
                                            @endif
                                        </svg>

                                        <!-- Glow Titik Fokus -->
                                        <div class="absolute -translate-x-1/2 -translate-y-1/2 rounded-full blur-lg pointer-events-none z-20"
                                             style="opacity: {{ $intensityOpacity }}; left: {{ $aimX }}%; top: {{ $aimY }}%; width: 90px; height: 90px; background: {{ $glow }};"></div>

                                        <!-- 3 Aktor -->
                                        @php
                                            $guruActors = [
                                                ['key' => 'ACTOR1', 'label' => 'A1', 'coord' => $a1],
                                                ['key' => 'ACTOR2', 'label' => 'A2', 'coord' => $a2],
                                                ['key' => 'ACTOR3', 'label' => 'A3', 'coord' => $a3],
                                            ];
                                        @endphp
                                        @foreach ($guruActors as $ga)
                                            @php $lit = $isWash || ($focusKey === $ga['key']); @endphp
                                            <div class="absolute -translate-x-1/2 -translate-y-1/2 z-30 flex flex-col items-center"
                                                 style="left: {{ $ga['coord']['x'] }}%; top: {{ $ga['coord']['y'] }}%;">
                                                <div class="w-7 h-7 rounded-full border-2 flex items-center justify-center text-[10px] font-bold"
                                                     style="{{ $lit ? 'background-color: #0b1915; border-color: '.$hex.'; color: #ffffff; box-shadow: 0 0 12px '.$glow.';' : 'background-color: #111827; border-color: #475569; color: #cbd5e1;' }}">
                                                    {{ $ga['label'] }}
                                                </div>
                                            </div>
                                        @endforeach

                                        <!-- Label Set di Kiri Bawah -->
                                        <div class="absolute left-2.5 bottom-2 z-20 pointer-events-none">
                                            <span class="px-2 py-0.5 rounded bg-[#111827]/90 border border-slate-700/70 text-[10px] text-slate-300">
                                                Set: <strong class="text-[#f2c95c]">{{ $setName }}</strong> ({{ $setDimension }} &bull; {{ $setPercent }}%)
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-[11px] text-slate-400">
                                    Suasana: <strong class="text-slate-200">{{ $mood }}</strong> &bull; {{ $lampMode }} ({{ $intensity }}%)
                                </p>
                            </div>

                            <!-- RINCIAN KEPUTUSAN SISWA & REFLEKSI (4 col) -->
                            <div class="lg:col-span-4 space-y-2.5">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    Rincian Keputusan Siswa
                                </p>

                                <div class="rounded-xl bg-[#0c1220] border border-slate-800 px-3.5 py-2.5 text-xs">
                                    <span class="text-[#f2c95c] font-semibold">M1 Ukuran Set:</span>
                                    <span class="text-slate-200">{{ $setName }} ({{ $setDimension }})</span>
                                </div>

                                <div class="rounded-xl bg-[#0c1220] border border-slate-800 px-3.5 py-2.5 text-xs">
                                    <span class="text-[#f2c95c] font-semibold">M2 Blocking:</span>
                                    <span class="text-slate-200">{{ $m2['option_name'] ?? 'Formasi Aktor' }}</span>
                                </div>

                                <div class="rounded-xl bg-[#0c1220] border border-slate-800 px-3.5 py-2.5 text-xs">
                                    <span class="text-[#f2c95c] font-semibold">M3 Pencahayaan:</span>
                                    <span class="text-slate-200">{{ $m3['option_title'] ?? $lampMode }} ({{ $intensity }}%)</span>
                                </div>

                                <div class="rounded-xl bg-[#0c1220] border border-slate-800 px-3.5 py-2.5 text-xs">
                                    <span class="text-[#f2c95c] font-semibold">M4 Warna &amp; Mood:</span>
                                    <span class="text-slate-200">{{ $colorName }} ({{ $mood }})</span>
                                </div>

                                <div class="pt-1">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                        Status Refleksi STEAM
                                    </p>
                                    @if ($reflection)
                                        <p class="text-xs text-emerald-300">
                                            &#10003; Terisi &mdash; &ldquo;{{ \Illuminate\Support\Str::limit($reflection->misi4_reflection ?? $reflection->misi1_reflection ?? 'Refleksi telah dikirim', 90) }}&rdquo;
                                        </p>
                                    @else
                                        <p class="text-xs text-slate-500">Belum mengisi refleksi pada sesi ini.</p>
                                    @endif
                                </div>
                            </div>

                            <!-- FORM PENILAIAN & FEEDBACK GURU (4 col) -->
                            <div class="lg:col-span-4 rounded-xl bg-[#0c1220] border border-slate-800 p-4 space-y-3">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#f2c95c]">
                                    Penilaian Karya Guru
                                </p>

                                <form method="POST" action="{{ route('guru.hasil.grade', $s) }}" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-xs text-slate-300 mb-1">Nilai Karya Panggung (Skala 0 &ndash; 100)</label>
                                        <input type="number" name="teacher_score" min="0" max="100" required
                                               value="{{ old('teacher_score', $s->teacher_score) }}"
                                               class="w-full px-3.5 py-2 rounded-xl bg-[#111927] border border-slate-700 text-sm text-white focus:outline-none focus:border-amber-400">
                                    </div>

                                    <div>
                                        <label class="block text-xs text-slate-300 mb-1">Catatan Evaluasi &amp; Apresiasi Guru</label>
                                        <textarea name="teacher_feedback" rows="3"
                                                  placeholder="Tuliskan umpan balik penyutradaraan untuk siswa..."
                                                  class="w-full px-3.5 py-2 rounded-xl bg-[#111927] border border-slate-700 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-400">{{ old('teacher_feedback', $s->teacher_feedback) }}</textarea>
                                    </div>

                                    <button type="submit"
                                            class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 text-xs font-bold uppercase tracking-wider shadow transition cursor-pointer">
                                        Simpan Nilai Karya &#10003;
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-8 text-center text-sm text-slate-400">
                        Belum ada hasil rancangan siswa yang sesuai dengan filter saat ini.
                    </div>
                @endforelse
            </div>
        </main>
    </div>
</body>
</html>
