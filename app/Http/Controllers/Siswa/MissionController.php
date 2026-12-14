<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use App\Models\MissionProgress;
use App\Models\MissionQuestion;
use App\Models\Reflection;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MissionController extends Controller
{
    private function getMisi1Presets(): array
    {
        return [
            'A' => [
                'code' => 'A',
                'name' => 'Set Minimalis',
                'width' => 3,
                'depth' => 2,
                'dimension' => '3m x 2m (6 m²)',
                'area' => 6,
                'set_percent' => 10,
                'space_percent' => 90,
                'description' => 'Fokus pada ruang terbuka luas untuk gerak koreografi dan dialog dinamis.',
            ],
            'B' => [
                'code' => 'B',
                'name' => 'Set Proporsional',
                'width' => 6,
                'depth' => 4,
                'dimension' => '6m x 4m (24 m²)',
                'area' => 24,
                'set_percent' => 40,
                'space_percent' => 60,
                'description' => 'Keseimbangan antara detail latar panggung dan ruang sirkulasi aktor.',
            ],
            'C' => [
                'code' => 'C',
                'name' => 'Set Dramatik Besar',
                'width' => 8,
                'depth' => 4,
                'dimension' => '8m x 4m (32 m²)',
                'area' => 32,
                'set_percent' => 53,
                'space_percent' => 47,
                'description' => 'Menonjolkan arsitektur latar megah dengan jalur aktor di bagian depan.',
            ],
            'CUSTOM' => [
                'code' => 'CUSTOM',
                'name' => 'Set Kustom Sutradara',
                'width' => 5,
                'depth' => 3,
                'dimension' => '5m x 3m (15 m²)',
                'area' => 15,
                'set_percent' => 25,
                'space_percent' => 75,
                'description' => 'Ukuran set dirancang bebas sesuai kebutuhan artistik adegan.',
            ],
        ];
    }

    private function getMisi2Presets(): array
    {
        return [
            'A' => [
                'code' => 'A',
                'name' => 'Sejajar',
                'badge_label' => 'Opsi A: Formasi Sejajar',
                'actors' => [
                    ['x' => 28, 'y' => 52],
                    ['x' => 50, 'y' => 52],
                    ['x' => 72, 'y' => 52],
                ],
            ],
            'B' => [
                'code' => 'B',
                'name' => 'Diagonal',
                'badge_label' => 'Opsi B: Formasi Diagonal',
                'actors' => [
                    ['x' => 30, 'y' => 26],
                    ['x' => 50, 'y' => 52],
                    ['x' => 72, 'y' => 76],
                ],
            ],
            'C' => [
                'code' => 'C',
                'name' => 'Segitiga',
                'badge_label' => 'Opsi C: Segitiga Seimbang',
                'actors' => [
                    ['x' => 50, 'y' => 24],
                    ['x' => 26, 'y' => 76],
                    ['x' => 74, 'y' => 76],
                ],
            ],
            'D' => [
                'code' => 'D',
                'name' => 'Terbalik',
                'badge_label' => 'Opsi D: Segitiga Terbalik',
                'actors' => [
                    ['x' => 50, 'y' => 76],
                    ['x' => 26, 'y' => 26],
                    ['x' => 74, 'y' => 26],
                ],
            ],
            'E' => [
                'code' => 'E',
                'name' => 'Melingkar',
                'badge_label' => 'Opsi E: Formasi Melingkar',
                'actors' => [
                    ['x' => 50, 'y' => 32],
                    ['x' => 34, 'y' => 64],
                    ['x' => 66, 'y' => 64],
                ],
            ],
            'F' => [
                'code' => 'F',
                'name' => 'Sisi Kiri',
                'badge_label' => 'Opsi F: Formasi Sisi Kiri',
                'actors' => [
                    ['x' => 24, 'y' => 28],
                    ['x' => 34, 'y' => 52],
                    ['x' => 24, 'y' => 76],
                ],
            ],
            'G' => [
                'code' => 'G',
                'name' => 'Formasi V',
                'badge_label' => 'Opsi G: Formasi V Terbuka',
                'actors' => [
                    ['x' => 50, 'y' => 64],
                    ['x' => 22, 'y' => 26],
                    ['x' => 78, 'y' => 26],
                ],
            ],
            'H' => [
                'code' => 'H',
                'name' => 'Asimetris',
                'badge_label' => 'Opsi H: Formasi Asimetris',
                'actors' => [
                    ['x' => 62, 'y' => 26],
                    ['x' => 24, 'y' => 68],
                    ['x' => 76, 'y' => 52],
                ],
            ],
        ];
    }

    private function getMisi3Options(): array
    {
        return [
            'SPOTLIGHT' => [
                'code' => 'SPOTLIGHT',
                'title' => 'SPOTLIGHT (LAMPU FOKUS)',
                'subtitle' => 'Cahaya terpusat & tajam pada titik fokus adegan',
                'mode_badge' => 'Mode: Spotlight (Fokus)',
            ],
            'WASH' => [
                'code' => 'WASH',
                'title' => 'WASH LIGHT (LAMPU SEBAR)',
                'subtitle' => 'Cahaya luas & merata menerangi seluruh area panggung',
                'mode_badge' => 'Mode: Wash Light (Sebar)',
            ],
        ];
    }

    private function getMisi4Palettes(): array
    {
        return [
            'MERAH' => [
                'code' => 'MERAH',
                'name' => 'Merah',
                'mood' => 'Tegang / Dramatik',
                'dot_hex' => '#ef4444',
                'beam_rgba_top' => 'rgba(239, 68, 68, 0.50)',
                'beam_rgba_mid' => 'rgba(239, 68, 68, 0.22)',
                'beam_rgba_bot' => 'rgba(239, 68, 68, 0.06)',
                'glow_rgba' => 'rgba(239, 68, 68, 0.55)',
                'border_hex' => '#f87171',
                'top_badge' => 'Suasana Aktif: Tegang & Dramatik (Merah)',
                'filter_badge' => 'Filter: Merah (Dramatik)',
            ],
            'BIRU' => [
                'code' => 'BIRU',
                'name' => 'Biru',
                'mood' => 'Malam / Melankolis',
                'dot_hex' => '#3b82f6',
                'beam_rgba_top' => 'rgba(59, 130, 246, 0.52)',
                'beam_rgba_mid' => 'rgba(59, 130, 246, 0.24)',
                'beam_rgba_bot' => 'rgba(59, 130, 246, 0.07)',
                'glow_rgba' => 'rgba(59, 130, 246, 0.60)',
                'border_hex' => '#60a5fa',
                'top_badge' => 'Suasana Aktif: Melankolis & Malam (Biru)',
                'filter_badge' => 'Filter: Biru (Melankolis)',
            ],
            'KUNING' => [
                'code' => 'KUNING',
                'name' => 'Kuning',
                'mood' => 'Ceria / Hangat',
                'dot_hex' => '#facc15',
                'beam_rgba_top' => 'rgba(250, 204, 21, 0.48)',
                'beam_rgba_mid' => 'rgba(250, 204, 21, 0.22)',
                'beam_rgba_bot' => 'rgba(250, 204, 21, 0.06)',
                'glow_rgba' => 'rgba(250, 204, 21, 0.55)',
                'border_hex' => '#fde047',
                'top_badge' => 'Suasana Aktif: Ceria & Hangat (Kuning)',
                'filter_badge' => 'Filter: Kuning (Hangat)',
            ],
            'UNGU' => [
                'code' => 'UNGU',
                'name' => 'Ungu',
                'mood' => 'Misterius / Magis',
                'dot_hex' => '#a855f7',
                'beam_rgba_top' => 'rgba(168, 85, 247, 0.50)',
                'beam_rgba_mid' => 'rgba(168, 85, 247, 0.22)',
                'beam_rgba_bot' => 'rgba(168, 85, 247, 0.06)',
                'glow_rgba' => 'rgba(168, 85, 247, 0.55)',
                'border_hex' => '#c084fc',
                'top_badge' => 'Suasana Aktif: Misterius & Magis (Ungu)',
                'filter_badge' => 'Filter: Ungu (Misterius)',
            ],
            'HIJAU' => [
                'code' => 'HIJAU',
                'name' => 'Hijau',
                'mood' => 'Alami / Eksperimental',
                'dot_hex' => '#22c55e',
                'beam_rgba_top' => 'rgba(34, 197, 94, 0.48)',
                'beam_rgba_mid' => 'rgba(34, 197, 94, 0.20)',
                'beam_rgba_bot' => 'rgba(34, 197, 94, 0.06)',
                'glow_rgba' => 'rgba(34, 197, 94, 0.50)',
                'border_hex' => '#4ade80',
                'top_badge' => 'Suasana Aktif: Alami & Eksperimental (Hijau)',
                'filter_badge' => 'Filter: Hijau (Alami)',
            ],
        ];
    }

    private function getMissionBrief(int $missionNumber, string $defaultTitle, string $defaultBrief): array
    {
        $brief = MissionQuestion::where('mission_number', $missionNumber)->first();

        return [
            'title' => $brief?->title ?: $defaultTitle,
            'brief_text' => $brief?->question_text ?: $defaultBrief,
        ];
    }

    private function getCurrentOrLatestSession(int $userId): GameSession
    {
        $session = GameSession::where('user_id', $userId)
            ->where('status', 'in_progress')
            ->latest('session_number')
            ->first();

        if (!$session) {
            $latestCompleted = GameSession::where('user_id', $userId)
                ->where('status', 'completed')
                ->latest('session_number')
                ->first();

            if ($latestCompleted) {
                return $latestCompleted;
            }

            DB::transaction(function () use ($userId, &$session) {
                $lastNumber = GameSession::where('user_id', $userId)->max('session_number') ?? 0;

                $session = GameSession::create([
                    'user_id' => $userId,
                    'session_number' => $lastNumber + 1,
                    'total_score' => 0,
                    'accuracy_percentage' => 0,
                    'status' => 'in_progress',
                ]);

                for ($i = 1; $i <= 4; $i++) {
                    MissionProgress::create([
                        'game_session_id' => $session->id,
                        'user_id' => $userId,
                        'mission_number' => $i,
                        'status' => $i === 1 ? 'in_progress' : 'locked',
                        'score' => 0,
                        'accuracy' => 0,
                    ]);
                }
            });
        }

        return $session;
    }

    private function hexToRgb(string $hex): array
    {
        $clean = ltrim($hex, '#');
        if (strlen($clean) !== 6 || !ctype_xdigit($clean)) {
            return [59, 130, 246];
        }

        return [
            hexdec(substr($clean, 0, 2)),
            hexdec(substr($clean, 2, 2)),
            hexdec(substr($clean, 4, 2)),
        ];
    }

    public function showMisi1(): View
    {
        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $misi1 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 1)
            ->firstOrFail();

        $brief = $this->getMissionBrief(
            1,
            'MISI 1 — KUSTOMISASI UKURAN SET PANGGUNG',
            'Panggung utama berukuran 10m × 6m (60 m²). Pilih preset atau atur sendiri lebar dan kedalaman set properti sesuai konsep pertunjukanmu!'
        );

        $presets = $this->getMisi1Presets();
        $savedAnswer = $misi1->answer_data ?? null;

        return view('siswa.misi1', [
            'user' => $user,
            'session' => $session,
            'misi1' => $misi1,
            'brief' => $brief,
            'presets' => $presets,
            'savedAnswer' => $savedAnswer,
            'selectedCode' => $savedAnswer['selected_option'] ?? 'B',
            'customWidth' => (int) ($savedAnswer['width'] ?? 6),
            'customDepth' => (int) ($savedAnswer['depth'] ?? 4),
            'setConcept' => $savedAnswer['set_concept'] ?? 'Ruang Tamu Klasik',
        ]);
    }

    public function submitMisi1(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'option' => ['required', 'in:A,B,C,CUSTOM'],
            'width' => ['required', 'integer', 'min:2', 'max:10'],
            'depth' => ['required', 'integer', 'min:2', 'max:6'],
            'set_concept' => ['nullable', 'string', 'max:80'],
        ], [
            'width.min' => 'Lebar set minimal 2 meter.',
            'width.max' => 'Lebar set maksimal 10 meter.',
            'depth.min' => 'Kedalaman set minimal 2 meter.',
            'depth.max' => 'Kedalaman set maksimal 6 meter.',
        ]);

        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);
        $presets = $this->getMisi1Presets();
        $preset = $presets[$validated['option']];

        $width = (int) $validated['width'];
        $depth = (int) $validated['depth'];
        $area = $width * $depth;
        $setPercent = (int) round(($area / 60) * 100);
        $spacePercent = max(0, 100 - $setPercent);
        $concept = trim($validated['set_concept'] ?? '') ?: 'Set Panggung Kustom';
        $optionName = $validated['option'] === 'CUSTOM' ? $concept : $preset['name'];

        DB::transaction(function () use ($user, $session, $validated, $optionName, $concept, $width, $depth, $area, $setPercent, $spacePercent) {
            $misi1 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 1)
                ->lockForUpdate()
                ->firstOrFail();

            $misi1->update([
                'status' => 'completed',
                'score' => 0,
                'accuracy' => 0,
                'answer_data' => [
                    'selected_option' => $validated['option'],
                    'option_name' => $optionName,
                    'set_concept' => $concept,
                    'width' => $width,
                    'depth' => $depth,
                    'area' => $area,
                    'dimension' => "{$width}m x {$depth}m ({$area} m²)",
                    'set_percent' => $setPercent,
                    'space_percent' => $spacePercent,
                    'feedback_title' => 'Rancangan Ukuran Set Tersimpan!',
                    'feedback_message' => "Set \"{$optionName}\" berukuran {$width}m × {$depth}m ({$area} m²) menggunakan {$setPercent}% area panggung dan menyisakan {$spacePercent}% ruang sirkulasi aktor.",
                    'answered_at' => now()->toDateTimeString(),
                ],
                'completed_at' => $misi1->completed_at ?? now(),
            ]);

            $misi2 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 2)
                ->first();

            if ($misi2 && $misi2->status === 'locked') {
                $misi2->update(['status' => 'in_progress']);
            }
        });

        return redirect()->route('siswa.misi1')->with('status', 'Rancangan ukuran set berhasil disimpan!');
    }

    public function showMisi2(): View|RedirectResponse
    {
        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $misi1 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 1)
            ->first();

        if (!$misi1 || $misi1->status !== 'completed') {
            return redirect()->route('siswa.misi1')->withErrors([
                'mission_lock' => 'Selesaikan pengaturan ukuran set pada Misi 1 terlebih dahulu sebelum masuk ke Misi 2.',
            ]);
        }

        $misi2 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 2)
            ->firstOrFail();

        $brief = $this->getMissionBrief(
            2,
            'MISI 2 — MENGATUR POSISI AKTOR (BLOCKING)',
            'Tiga aktor sedang berdialog penting. Pilih template tata letak posisi aktor (A–H) atau geser langsung ketiga aktor di atas panggung secara bebas sesuai konsep penyutradaraanmu!'
        );

        $presets = $this->getMisi2Presets();
        $savedAnswer = $misi2->answer_data ?? null;
        $selectedCode = $savedAnswer['selected_option'] ?? 'C';
        $actors = $savedAnswer['actors'] ?? $presets['C']['actors'];

        return view('siswa.misi2', [
            'user' => $user,
            'session' => $session,
            'misi1' => $misi1,
            'misi2' => $misi2,
            'brief' => $brief,
            'presets' => $presets,
            'savedAnswer' => $savedAnswer,
            'selectedCode' => $selectedCode,
            'actors' => $actors,
        ]);
    }

    public function submitMisi2(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'option' => ['required', 'in:A,B,C,D,E,F,G,H,CUSTOM'],
            'formation_name' => ['nullable', 'string', 'max:80'],
            'actor1_x' => ['required', 'integer', 'min:10', 'max:90'],
            'actor1_y' => ['required', 'integer', 'min:14', 'max:88'],
            'actor2_x' => ['required', 'integer', 'min:10', 'max:90'],
            'actor2_y' => ['required', 'integer', 'min:14', 'max:88'],
            'actor3_x' => ['required', 'integer', 'min:10', 'max:90'],
            'actor3_y' => ['required', 'integer', 'min:14', 'max:88'],
        ]);

        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $misi1 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 1)
            ->first();

        if (!$misi1 || $misi1->status !== 'completed') {
            return redirect()->route('siswa.misi1')->withErrors([
                'mission_lock' => 'Selesaikan Misi 1 terlebih dahulu.',
            ]);
        }

        $presets = $this->getMisi2Presets();
        $code = $validated['option'];
        $customLabel = trim($validated['formation_name'] ?? '');

        if ($code !== 'CUSTOM' && isset($presets[$code])) {
            $optionName = $customLabel !== '' ? $customLabel : $presets[$code]['name'];
            $badgeLabel = "Opsi {$code}: {$optionName}";
        } else {
            $optionName = $customLabel !== '' ? $customLabel : 'Formasi Kustom Bebas';
            $badgeLabel = "Kustom: {$optionName}";
        }

        $actors = [
            ['x' => (int) $validated['actor1_x'], 'y' => (int) $validated['actor1_y']],
            ['x' => (int) $validated['actor2_x'], 'y' => (int) $validated['actor2_y']],
            ['x' => (int) $validated['actor3_x'], 'y' => (int) $validated['actor3_y']],
        ];

        DB::transaction(function () use ($user, $session, $code, $optionName, $badgeLabel, $actors) {
            $misi2 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 2)
                ->lockForUpdate()
                ->firstOrFail();

            $misi2->update([
                'status' => 'completed',
                'score' => 0,
                'accuracy' => 0,
                'answer_data' => [
                    'selected_option' => $code,
                    'option_name' => $optionName,
                    'badge_label' => $badgeLabel,
                    'actors' => $actors,
                    'feedback_title' => 'Tata Letak Blocking Tersimpan!',
                    'feedback_message' => "Komposisi \"{$optionName}\" berhasil disimpan (Aktor 1: {$actors[0]['x']}%,{$actors[0]['y']}% • Aktor 2: {$actors[1]['x']}%,{$actors[1]['y']}% • Aktor 3: {$actors[2]['x']}%,{$actors[2]['y']}%).",
                    'answered_at' => now()->toDateTimeString(),
                ],
                'completed_at' => $misi2->completed_at ?? now(),
            ]);

            $misi3 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 3)
                ->first();

            if ($misi3 && $misi3->status === 'locked') {
                $misi3->update(['status' => 'in_progress']);
            }
        });

        return redirect()->route('siswa.misi2')->with('status', 'Tata letak blocking aktor berhasil disimpan!');
    }

    public function showMisi3(): View|RedirectResponse
    {
        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $misi1 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 1)
            ->first();

        if (!$misi1 || $misi1->status !== 'completed') {
            return redirect()->route('siswa.misi1')->withErrors([
                'mission_lock' => 'Selesaikan Misi 1 terlebih dahulu sebelum masuk ke Misi 3.',
            ]);
        }

        $misi2 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 2)
            ->first();

        if (!$misi2 || $misi2->status !== 'completed') {
            return redirect()->route('siswa.misi2')->withErrors([
                'mission_lock' => 'Selesaikan pengaturan posisi aktor pada Misi 2 terlebih dahulu.',
            ]);
        }

        $misi3 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 3)
            ->firstOrFail();

        $brief = $this->getMissionBrief(
            3,
            'MISI 3 — KUSTOMISASI JENIS & ARAH LAMPU PANGGUNG',
            'Pilih teknik pencahayaan (Spotlight Fokus atau Wash Light Sebar) serta atur arah fokus sorot dan intensitas cahaya untuk mendukung adeganmu!'
        );

        $options = $this->getMisi3Options();
        $savedAnswer = $misi3->answer_data ?? null;
        $actors = $misi2->answer_data['actors'] ?? $this->getMisi2Presets()['C']['actors'];

        $setLabel = $misi1->answer_data['option_name'] ?? 'Set Proporsional';
        $blockingLabel = $misi2->answer_data['option_name'] ?? 'Segitiga';

        return view('siswa.misi3', [
            'user' => $user,
            'session' => $session,
            'misi1' => $misi1,
            'misi2' => $misi2,
            'misi3' => $misi3,
            'brief' => $brief,
            'options' => $options,
            'actors' => $actors,
            'savedAnswer' => $savedAnswer,
            'selectedCode' => $savedAnswer['selected_option'] ?? 'SPOTLIGHT',
            'focusTarget' => $savedAnswer['focus_target'] ?? 'ACTOR1',
            'lightIntensity' => (int) ($savedAnswer['intensity'] ?? 80),
            'activeStageSummary' => "Panggung Aktif: {$setLabel} + {$blockingLabel}",
        ]);
    }

    public function submitMisi3(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'option' => ['required', 'in:SPOTLIGHT,WASH'],
            'focus_target' => ['required', 'in:ACTOR1,ACTOR2,ACTOR3,CENTER'],
            'intensity' => ['required', 'integer', 'min:40', 'max:100'],
        ]);

        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $completedPrerequisites = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->whereIn('mission_number', [1, 2])
            ->where('status', 'completed')
            ->count();

        if ($completedPrerequisites < 2) {
            return redirect()->route('siswa.misi2')->withErrors([
                'mission_lock' => 'Selesaikan Misi 1 dan Misi 2 terlebih dahulu.',
            ]);
        }

        $options = $this->getMisi3Options();
        $chosen = $options[$validated['option']];
        $targetLabels = [
            'ACTOR1' => 'Aktor Utama',
            'ACTOR2' => 'Aktor 2',
            'ACTOR3' => 'Aktor 3',
            'CENTER' => 'Tengah Panggung',
        ];
        $targetLabel = $targetLabels[$validated['focus_target']] ?? 'Aktor Utama';
        $intensity = (int) $validated['intensity'];

        DB::transaction(function () use ($user, $session, $chosen, $validated, $targetLabel, $intensity) {
            $misi3 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 3)
                ->lockForUpdate()
                ->firstOrFail();

            $misi3->update([
                'status' => 'completed',
                'score' => 0,
                'accuracy' => 0,
                'answer_data' => [
                    'selected_option' => $chosen['code'],
                    'option_title' => $chosen['title'],
                    'mode_badge' => $chosen['mode_badge'],
                    'focus_target' => $validated['focus_target'],
                    'focus_target_label' => $targetLabel,
                    'intensity' => $intensity,
                    'feedback_title' => 'Konfigurasi Lampu Panggung Tersimpan!',
                    'feedback_message' => "{$chosen['title']} diarahkan ke {$targetLabel} dengan intensitas cahaya {$intensity}%.",
                    'answered_at' => now()->toDateTimeString(),
                ],
                'completed_at' => $misi3->completed_at ?? now(),
            ]);

            $misi4 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 4)
                ->first();

            if ($misi4 && $misi4->status === 'locked') {
                $misi4->update(['status' => 'in_progress']);
            }
        });

        return redirect()->route('siswa.misi3')->with('status', 'Pengaturan jenis lampu panggung berhasil disimpan!');
    }

    public function showMisi4(): View|RedirectResponse
    {
        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $progressRecords = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->whereIn('mission_number', [1, 2, 3])
            ->get()
            ->keyBy('mission_number');

        for ($m = 1; $m <= 3; $m++) {
            if (!$progressRecords->get($m) || $progressRecords->get($m)->status !== 'completed') {
                return redirect()->route("siswa.misi{$m}")->withErrors([
                    'mission_lock' => "Selesaikan Misi {$m} terlebih dahulu sebelum masuk ke Misi 4.",
                ]);
            }
        }

        $misi4 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 4)
            ->firstOrFail();

        $brief = $this->getMissionBrief(
            4,
            'MISI 4 — KUSTOMISASI WARNA LAMPU & SUASANA ADEGAN',
            'Pilih palet warna atau tentukan warna filter lampu panggungmu sendiri serta tuliskan suasana dramatik yang ingin kamu bangun!'
        );

        $palettes = $this->getMisi4Palettes();
        $savedAnswer = $misi4->answer_data ?? null;
        $actors = $progressRecords->get(2)->answer_data['actors'] ?? $this->getMisi2Presets()['C']['actors'];
        $lightMode = $progressRecords->get(3)->answer_data['selected_option'] ?? 'SPOTLIGHT';
        $focusTarget = $progressRecords->get(3)->answer_data['focus_target'] ?? 'ACTOR1';

        return view('siswa.misi4', [
            'user' => $user,
            'session' => $session,
            'misi1' => $progressRecords->get(1),
            'misi2' => $progressRecords->get(2),
            'misi3' => $progressRecords->get(3),
            'misi4' => $misi4,
            'brief' => $brief,
            'palettes' => $palettes,
            'actors' => $actors,
            'lightMode' => $lightMode,
            'focusTarget' => $focusTarget,
            'savedAnswer' => $savedAnswer,
            'selectedCode' => $savedAnswer['selected_option'] ?? 'BIRU',
            'customHex' => $savedAnswer['dot_hex'] ?? '#3b82f6',
            'customMood' => $savedAnswer['mood'] ?? 'Malam / Melankolis',
        ]);
    }

    public function submitMisi4(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'option' => ['required', 'in:MERAH,BIRU,KUNING,UNGU,HIJAU,CUSTOM'],
            'custom_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'mood_label' => ['nullable', 'string', 'max:80'],
        ], [
            'custom_hex.regex' => 'Format warna hex tidak valid.',
        ]);

        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $completedPrerequisites = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->whereIn('mission_number', [1, 2, 3])
            ->where('status', 'completed')
            ->count();

        if ($completedPrerequisites < 3) {
            return redirect()->route('siswa.misi3')->withErrors([
                'mission_lock' => 'Selesaikan Misi 1, 2, dan 3 terlebih dahulu.',
            ]);
        }

        $palettes = $this->getMisi4Palettes();
        $code = $validated['option'];
        $hex = strtolower($validated['custom_hex']);
        [$r, $g, $b] = $this->hexToRgb($hex);

        if ($code !== 'CUSTOM' && isset($palettes[$code])) {
            $base = $palettes[$code];
            $colorName = $base['name'];
            $mood = trim($validated['mood_label'] ?? '') ?: $base['mood'];
        } else {
            $colorName = 'Warna Kustom (' . strtoupper($hex) . ')';
            $mood = trim($validated['mood_label'] ?? '') ?: 'Atmosfer Kustom Sutradara';
        }

        DB::transaction(function () use ($user, $session, $code, $colorName, $mood, $hex, $r, $g, $b) {
            $misi4 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 4)
                ->lockForUpdate()
                ->firstOrFail();

            $misi4->update([
                'status' => 'completed',
                'score' => 0,
                'accuracy' => 0,
                'answer_data' => [
                    'selected_option' => $code,
                    'color_name' => $colorName,
                    'mood' => $mood,
                    'dot_hex' => $hex,
                    'beam_rgba_top' => "rgba({$r}, {$g}, {$b}, 0.52)",
                    'beam_rgba_mid' => "rgba({$r}, {$g}, {$b}, 0.24)",
                    'beam_rgba_bot' => "rgba({$r}, {$g}, {$b}, 0.07)",
                    'glow_rgba' => "rgba({$r}, {$g}, {$b}, 0.60)",
                    'border_hex' => $hex,
                    'top_badge' => "Suasana Aktif: {$mood} ({$colorName})",
                    'filter_badge' => "Filter: {$colorName} ({$mood})",
                    'feedback_title' => 'Atmosfer Warna Pencahayaan Tersimpan!',
                    'feedback_message' => "Filter cahaya {$colorName} diterapkan untuk membangun suasana \"{$mood}\" pada keseluruhan panggung.",
                    'answered_at' => now()->toDateTimeString(),
                ],
                'completed_at' => $misi4->completed_at ?? now(),
            ]);

            $session->update([
                'status' => 'completed',
                'completed_at' => $session->completed_at ?? now(),
            ]);
        });

        return redirect()->route('siswa.misi4')->with('status', 'Warna lampu & atmosfer panggung berhasil disimpan!');
    }

    public function showHasilAkhir(Request $request): View|RedirectResponse
    {
        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $progressRecords = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->whereIn('mission_number', [1, 2, 3, 4])
            ->get()
            ->keyBy('mission_number');

        for ($missionNo = 1; $missionNo <= 4; $missionNo++) {
            $record = $progressRecords->get($missionNo);
            if (!$record || $record->status !== 'completed') {
                return redirect()->route("siswa.misi{$missionNo}")->withErrors([
                    'mission_lock' => "Selesaikan Misi {$missionNo} terlebih dahulu sebelum melihat gabungan hasil panggung.",
                ]);
            }
        }

        $m1Data = $progressRecords->get(1)->answer_data ?? [];
        $m2Data = $progressRecords->get(2)->answer_data ?? [];
        $m3Data = $progressRecords->get(3)->answer_data ?? [];
        $m4Data = $progressRecords->get(4)->answer_data ?? [];

        $stagePreview = [
            'set_name' => $m1Data['option_name'] ?? 'Set Proporsional',
            'set_concept' => $m1Data['set_concept'] ?? 'Set Panggung',
            'set_dimension' => $m1Data['dimension'] ?? '6m x 4m (24 m²)',
            'set_width_percent' => max(22, min(92, (int) round((($m1Data['width'] ?? 6) / 10) * 100))),
            'set_height_percent' => max(22, min(86, (int) round((($m1Data['depth'] ?? 4) / 6) * 100))),
            'set_percent' => (int) ($m1Data['set_percent'] ?? 40),
            'space_percent' => (int) ($m1Data['space_percent'] ?? 60),
            'blocking_name' => $m2Data['option_name'] ?? 'Segitiga',
            'actors' => $m2Data['actors'] ?? $this->getMisi2Presets()['C']['actors'],
            'light_mode' => $m3Data['selected_option'] ?? 'SPOTLIGHT',
            'light_title' => $m3Data['option_title'] ?? 'SPOTLIGHT (LAMPU FOKUS)',
            'focus_target' => $m3Data['focus_target'] ?? 'ACTOR1',
            'focus_target_label' => $m3Data['focus_target_label'] ?? 'Aktor Utama',
            'intensity' => (int) ($m3Data['intensity'] ?? 80),
            'color_name' => $m4Data['color_name'] ?? 'Biru',
            'mood' => $m4Data['mood'] ?? 'Malam / Melankolis',
            'dot_hex' => $m4Data['dot_hex'] ?? '#3b82f6',
            'beam_rgba_top' => $m4Data['beam_rgba_top'] ?? 'rgba(59, 130, 246, 0.52)',
            'beam_rgba_mid' => $m4Data['beam_rgba_mid'] ?? 'rgba(59, 130, 246, 0.24)',
            'beam_rgba_bot' => $m4Data['beam_rgba_bot'] ?? 'rgba(59, 130, 246, 0.07)',
            'glow_rgba' => $m4Data['glow_rgba'] ?? 'rgba(59, 130, 246, 0.60)',
        ];

        $missionSummary = [
            [
                'number' => 1,
                'title' => 'MISI 1 — Ukuran & Konsep Set',
                'steam_tag' => 'Math & Engineering',
                'choice_summary' => "{$stagePreview['set_name']} • {$stagePreview['set_dimension']}",
                'detail_note' => "Proporsi set {$stagePreview['set_percent']}% dan ruang gerak aktor {$stagePreview['space_percent']}%.",
            ],
            [
                'number' => 2,
                'title' => 'MISI 2 — Blocking Posisi Aktor',
                'steam_tag' => 'Arts & Engineering',
                'choice_summary' => $stagePreview['blocking_name'],
                'detail_note' => 'Tata letak 3 aktor telah ditempatkan pada zona panggung.',
            ],
            [
                'number' => 3,
                'title' => 'MISI 3 — Jenis & Fokus Lampu',
                'steam_tag' => 'Science & Engineering',
                'choice_summary' => $stagePreview['light_title'],
                'detail_note' => "Fokus sorot: {$stagePreview['focus_target_label']} (Intensitas {$stagePreview['intensity']}%).",
            ],
            [
                'number' => 4,
                'title' => 'MISI 4 — Warna & Suasana Lampu',
                'steam_tag' => 'Science & Arts',
                'choice_summary' => "{$stagePreview['color_name']} — {$stagePreview['mood']}",
                'detail_note' => 'Filter warna diterapkan ke seluruh pencahayaan panggung.',
            ],
        ];

        $hasReflection = Reflection::where('user_id', $user->id)
            ->where('game_session_id', $session->id)
            ->exists();

        $kelas = trim((string) $request->query('kelas', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $availableClasses = User::where('role', 'siswa')
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $completedBase = GameSession::where('status', 'completed')
            ->whereHas('user', fn ($q) => $q->where('role', 'siswa'));

        $totalCompletedSessions = (clone $completedBase)->count();
        $totalGradedSessions = (clone $completedBase)->whereNotNull('teacher_score')->count();
        $totalPendingGrade = (clone $completedBase)->whereNull('teacher_score')->count();
        $averageTeacherScore = $totalGradedSessions > 0
            ? (int) round((clone $completedBase)->whereNotNull('teacher_score')->avg('teacher_score'))
            : null;

        $sessions = GameSession::with([
            'user:id,name,username,kelas',
            'missionProgresses',
            'reflection',
        ])
            ->where('user_id', $user->id)
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('siswa.hasil', [
            'user' => $user,
            'session' => $session,
            'stagePreview' => $stagePreview,
            'missionSummary' => $missionSummary,
            'hasReflection' => $hasReflection,
            'sessions' => $sessions,
            'availableClasses' => $availableClasses,
            'kelas' => $kelas,
            'statusFilter' => $statusFilter,
            'totalCompletedSessions' => $totalCompletedSessions,
            'totalGradedSessions' => $totalGradedSessions,
            'totalPendingGrade' => $totalPendingGrade,
            'averageTeacherScore' => $averageTeacherScore,
        ]);
    }

    public function showRefleksi(): View|RedirectResponse
    {
        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $progressRecords = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->whereIn('mission_number', [1, 2, 3, 4])
            ->get()
            ->keyBy('mission_number');

        for ($missionNo = 1; $missionNo <= 4; $missionNo++) {
            $record = $progressRecords->get($missionNo);
            if (!$record || $record->status !== 'completed') {
                return redirect()->route("siswa.misi{$missionNo}")->withErrors([
                    'mission_lock' => "Selesaikan Misi {$missionNo} terlebih dahulu sebelum membuka halaman Refleksi.",
                ]);
            }
        }

        $existingReflection = Reflection::where('user_id', $user->id)
            ->where('game_session_id', $session->id)
            ->first();

        $m1Data = $progressRecords->get(1)->answer_data ?? [];
        $m2Data = $progressRecords->get(2)->answer_data ?? [];
        $m3Data = $progressRecords->get(3)->answer_data ?? [];
        $m4Data = $progressRecords->get(4)->answer_data ?? [];

        $reflectionCards = [
            [
                'number' => 1,
                'field' => 'misi1_reflection',
                'badge_label' => 'MISI 1',
                'steam_tag' => 'Math & Engineering',
                'choice_badge' => 'Rancanganmu: ' . ($m1Data['option_name'] ?? 'Set Panggung') . ' (' . ($m1Data['dimension'] ?? '6m x 4m') . ')',
                'title' => 'MISI 1: UKURAN & KONSEP SET',
                'question' => 'Mengapa kamu merancang ukuran dan konsep set properti tersebut untuk pertunjukanmu?',
                'placeholder' => 'Jelaskan alasan ukuran dan proporsi ruang panggung yang kamu pilih...',
                'saved_text' => $existingReflection?->misi1_reflection,
            ],
            [
                'number' => 2,
                'field' => 'misi2_reflection',
                'badge_label' => 'MISI 2',
                'steam_tag' => 'Arts & Engineering',
                'choice_badge' => 'Rancanganmu: ' . ($m2Data['option_name'] ?? 'Blocking Kustom'),
                'title' => 'MISI 2: BLOCKING POSISI AKTOR',
                'question' => 'Apa pertimbangan artistikmu dalam menempatkan posisi ketiga aktor di atas panggung?',
                'placeholder' => 'Jelaskan alasan penempatan posisi aktor dan arah pandang penonton...',
                'saved_text' => $existingReflection?->misi2_reflection,
            ],
            [
                'number' => 3,
                'field' => 'misi3_reflection',
                'badge_label' => 'MISI 3',
                'steam_tag' => 'Science & Engineering',
                'choice_badge' => 'Rancanganmu: ' . ($m3Data['option_title'] ?? 'Spotlight') . ' (' . ($m3Data['focus_target_label'] ?? 'Aktor Utama') . ')',
                'title' => 'MISI 3: JENIS & FOKUS LAMPU',
                'question' => 'Mengapa teknik pencahayaan dan titik fokus lampu tersebut sesuai dengan adegan yang kamu rancang?',
                'placeholder' => 'Jelaskan alasan pemilihan jenis dan fokus sorot lampu...',
                'saved_text' => $existingReflection?->misi3_reflection,
            ],
            [
                'number' => 4,
                'field' => 'misi4_reflection',
                'badge_label' => 'MISI 4',
                'steam_tag' => 'Science & Arts',
                'choice_badge' => 'Rancanganmu: ' . ($m4Data['color_name'] ?? 'Biru') . ' (' . ($m4Data['mood'] ?? 'Melankolis') . ')',
                'title' => 'MISI 4: WARNA & SUASANA LAMPU',
                'question' => 'Bagaimana warna cahaya yang kamu pilih memperkuat emosi atau suasana cerita?',
                'placeholder' => 'Jelaskan pengaruh warna lampu terhadap suasana adegan...',
                'saved_text' => $existingReflection?->misi4_reflection,
            ],
        ];

        return view('siswa.refleksi', [
            'user' => $user,
            'session' => $session,
            'reflectionCards' => $reflectionCards,
            'existingReflection' => $existingReflection,
        ]);
    }

    public function submitRefleksi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'misi1_reflection' => ['required', 'string', 'min:5', 'max:300'],
            'misi2_reflection' => ['required', 'string', 'min:5', 'max:300'],
            'misi3_reflection' => ['required', 'string', 'min:5', 'max:300'],
            'misi4_reflection' => ['required', 'string', 'min:5', 'max:300'],
        ], [
            'misi1_reflection.required' => 'Refleksi Misi 1 wajib diisi.',
            'misi1_reflection.min' => 'Refleksi Misi 1 minimal 5 karakter.',
            'misi1_reflection.max' => 'Refleksi Misi 1 maksimal 300 karakter.',
            'misi2_reflection.required' => 'Refleksi Misi 2 wajib diisi.',
            'misi2_reflection.min' => 'Refleksi Misi 2 minimal 5 karakter.',
            'misi2_reflection.max' => 'Refleksi Misi 2 maksimal 300 karakter.',
            'misi3_reflection.required' => 'Refleksi Misi 3 wajib diisi.',
            'misi3_reflection.min' => 'Refleksi Misi 3 minimal 5 karakter.',
            'misi3_reflection.max' => 'Refleksi Misi 3 maksimal 300 karakter.',
            'misi4_reflection.required' => 'Refleksi Misi 4 wajib diisi.',
            'misi4_reflection.min' => 'Refleksi Misi 4 minimal 5 karakter.',
            'misi4_reflection.max' => 'Refleksi Misi 4 maksimal 300 karakter.',
        ]);

        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $completedCount = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->whereIn('mission_number', [1, 2, 3, 4])
            ->where('status', 'completed')
            ->count();

        if ($completedCount < 4) {
            return redirect()->route('siswa.misi4')->withErrors([
                'mission_lock' => 'Selesaikan seluruh Misi 1 sampai Misi 4 terlebih dahulu sebelum mengirim refleksi!',
            ]);
        }

        $alreadySubmitted = Reflection::where('user_id', $user->id)
            ->where('game_session_id', $session->id)
            ->exists();

        if ($alreadySubmitted) {
            return redirect()->route('siswa.refleksi')->with('info', 'Refleksi untuk rancangan panggung ini sudah dikirim kepada guru.');
        }

        Reflection::create([
            'user_id' => $user->id,
            'game_session_id' => $session->id,
            'misi1_reflection' => trim($validated['misi1_reflection']),
            'misi2_reflection' => trim($validated['misi2_reflection']),
            'misi3_reflection' => trim($validated['misi3_reflection']),
            'misi4_reflection' => trim($validated['misi4_reflection']),
            'submitted_at' => now(),
        ]);

        return redirect()->route('siswa.refleksi')->with('reflection_saved', 'Refleksi penyutradaraan berhasil disimpan dan dikirim untuk dinilai guru!');
    }
}
