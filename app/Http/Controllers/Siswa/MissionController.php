<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use App\Models\MissionProgress;
use App\Models\MissionQuestion;
use App\Models\Reflection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MissionController extends Controller
{
    /**
     * Daftar opsi jawaban Misi 1 beserta data perhitungan proporsi panggung (10m x 6m = 60 m²).
     */
    private function getMisi1Options(): array
    {
        return [
            'A' => [
                'code' => 'A',
                'name' => 'Set Kecil',
                'dimension' => '3m x 2m (6 m²)',
                'width' => 3,
                'depth' => 2,
                'area' => 6,
                'set_percent' => 10,
                'space_percent' => 90,
                'is_correct' => false,
                'feedback_title' => 'Kurang Proporsional! (+0 Poin)',
                'feedback_message' => 'Ukuran 3m × 2m (6 m²) hanya memakai 10% dari luas panggung (60 m²). Set properti terlalu kecil sehingga panggung terlihat kosong dan latar adegan kurang mendukung.',
            ],
            'B' => [
                'code' => 'B',
                'name' => 'Set Sedang',
                'dimension' => '6m x 4m (24 m²)',
                'width' => 6,
                'depth' => 4,
                'area' => 24,
                'set_percent' => 40,
                'space_percent' => 60,
                'is_correct' => true,
                'feedback_title' => 'Tepat Sekali! (+100 Poin)',
                'feedback_message' => 'Ukuran 6m × 4m (24 m²) hanya menggunakan 40% dari total luas panggung (60 m²), sehingga menyisakan ruang gerak 60% yang aman dan nyaman bagi aktor.',
            ],
            'C' => [
                'code' => 'C',
                'name' => 'Set Besar',
                'dimension' => '9m x 5m (45 m²)',
                'width' => 9,
                'depth' => 5,
                'area' => 45,
                'set_percent' => 75,
                'space_percent' => 25,
                'is_correct' => false,
                'feedback_title' => 'Terlalu Sempit! (+0 Poin)',
                'feedback_message' => 'Ukuran 9m × 5m (45 m²) memakan 75% luas panggung dan hanya menyisakan 25% ruang gerak (kurang dari syarat minimal 40% ruang kosong untuk aktor).',
            ],
            'D' => [
                'code' => 'D',
                'name' => 'Set Ekstra Besar',
                'dimension' => '10m x 6m (60 m²)',
                'width' => 10,
                'depth' => 6,
                'area' => 60,
                'set_percent' => 100,
                'space_percent' => 0,
                'is_correct' => false,
                'feedback_title' => 'Tidak Ada Ruang Aktor! (+0 Poin)',
                'feedback_message' => 'Ukuran 10m × 6m (60 m²) memenuhi 100% seluruh area panggung sehingga tidak tersisa ruang gerak (0%) untuk sirkulasi aktor.',
            ],
        ];
    }

    /**
     * Daftar 8 opsi tata letak posisi aktor (A-H) untuk Misi 2: Blocking Aktor.
     */
    private function getMisi2Options(): array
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
                'is_correct' => false,
                'feedback_title' => 'Komposisi Terlalu Kaku! (+0 Poin)',
                'feedback_message' => 'Formasi Sejajar (Opsi A) membuat ketiga aktor berdiri dalam satu garis datar di area Center sehingga menghilangkan kedalaman visual panggung.',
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
                'is_correct' => false,
                'feedback_title' => 'Kurang Seimbang! (+0 Poin)',
                'feedback_message' => 'Formasi Diagonal (Opsi B) mengarahkan fokus hanya ke satu sisi panggung dan membuat sisi lainnya tampak kosong.',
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
                'is_correct' => true,
                'feedback_title' => 'Komposisi Tepat! (+100 Poin)',
                'feedback_message' => 'Formasi Segitiga (Opsi C) menciptakan kedalaman visual panggung yang harmonis, menjaga garis pandang penonton tetap terbuka, dan menonjolkan aktor utama di titik puncak.',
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
                'is_correct' => false,
                'feedback_title' => 'Garis Pandang Terhalang! (+0 Poin)',
                'feedback_message' => 'Formasi Terbalik (Opsi D) menempatkan aktor di tengah depan yang berisiko menghalangi pandangan penonton ke bagian tengah panggung.',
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
                'is_correct' => false,
                'feedback_title' => 'Aktor Membelakangi Penonton! (+0 Poin)',
                'feedback_message' => 'Formasi Melingkar rapat (Opsi E) membuat aktor saling berhadapan dalam lingkaran sempit sehingga ekspresi wajah tertutup dari arah penonton.',
            ],
            'F' => [
                'code' => 'F',
                'name' => 'Sisi Kiri',
                'badge_label' => 'Opsi F: Menumpuk Sisi Kiri',
                'actors' => [
                    ['x' => 24, 'y' => 28],
                    ['x' => 34, 'y' => 52],
                    ['x' => 24, 'y' => 76],
                ],
                'is_correct' => false,
                'feedback_title' => 'Panggung Tidak Seimbang! (+0 Poin)',
                'feedback_message' => 'Penempatan seluruh aktor di Sisi Kiri (Opsi F) membuat area kanan panggung kosong dan mengganggu keseimbangan visual.',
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
                'is_correct' => false,
                'feedback_title' => 'Jarak Dialog Terlalu Jauh! (+0 Poin)',
                'feedback_message' => 'Formasi V (Opsi G) menarik dua aktor terlalu jauh ke sudut belakang panggung sehingga interaksi dialog tiga arah kurang fokus.',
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
                'is_correct' => false,
                'feedback_title' => 'Fokus Adegan Tersebar! (+0 Poin)',
                'feedback_message' => 'Formasi Asimetris (Opsi H) belum membentuk segitiga seimbang yang mengarahkan titik fokus penonton secara harmonis.',
            ],
        ];
    }

    /**
     * Daftar opsi pilihan jenis lampu panggung untuk Misi 3.
     */
    private function getMisi3Options(): array
    {
        return [
            'SPOTLIGHT' => [
                'code' => 'SPOTLIGHT',
                'title' => 'SPOTLIGHT (LAMPU FOKUS)',
                'subtitle' => 'Cahaya terpusat & tajam pada satu titik fokus',
                'mode_badge' => 'Mode: Spotlight (Fokus)',
                'is_correct' => true,
                'feedback_title' => 'Pilihan Tepat! (+100 Poin)',
                'feedback_message' => 'Spotlight mengarahkan berkas cahaya tajam hanya pada aktor utama sehingga pusat perhatian penonton terkunci pada dialog inti, sementara set dan aktor lain tetap dalam bayangan lembut.',
            ],
            'WASH' => [
                'code' => 'WASH',
                'title' => 'WASH LIGHT (LAMPU SEBAR)',
                'subtitle' => 'Cahaya luas & merata menerangi seluruh area panggung',
                'mode_badge' => 'Mode: Wash Light (Sebar)',
                'is_correct' => false,
                'feedback_title' => 'Kurang Fokus pada Aktor Utama! (+0 Poin)',
                'feedback_message' => 'Wash Light menerangi seluruh area panggung secara merata sehingga perhatian penonton terpecah ke properti dan aktor lain, bukan terfokus penuh pada aktor utama.',
            ],
        ];
    }

    /**
     * Daftar 5 pilihan warna lampu panggung untuk Misi 4: Menentukan Warna Lampu.
     */
    private function getMisi4Options(): array
    {
        return [
            'MERAH' => [
                'code' => 'MERAH',
                'name' => 'Merah',
                'mood' => 'Tegang / Marah',
                'dot_hex' => '#ef4444',
                'beam_rgba_top' => 'rgba(239, 68, 68, 0.50)',
                'beam_rgba_mid' => 'rgba(239, 68, 68, 0.22)',
                'beam_rgba_bot' => 'rgba(239, 68, 68, 0.06)',
                'glow_rgba' => 'rgba(239, 68, 68, 0.55)',
                'border_hex' => '#f87171',
                'top_badge' => 'Suasana Aktif: Tegang & Marah (Merah)',
                'filter_badge' => 'Filter: Merah (Tegang)',
                'is_correct' => false,
                'feedback_title' => 'Suasana Kurang Sesuai! (+0 Poin)',
                'feedback_message' => 'Cahaya merah memiliki gelombang panjang berenergi tinggi yang memicu emosi marah, bahaya, atau konflik panas, sehingga tidak cocok untuk suasana malam yang sunyi dan melankolis.',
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
                'is_correct' => true,
                'feedback_title' => 'Suasana Tepat! (+100 Poin)',
                'feedback_message' => 'Cahaya biru memiliki panjang gelombang sejuk yang secara psikologis menciptakan kesan malam hari, ketenangan, serta kedalaman emosi sedih atau melankolis pada adegan.',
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
                'filter_badge' => 'Filter: Kuning (Ceria)',
                'is_correct' => false,
                'feedback_title' => 'Terlalu Ceria untuk Adegan Penutup! (+0 Poin)',
                'feedback_message' => 'Cahaya kuning memberikan kesan pagi hari, keceriaan, dan kehangatan optimis, sehingga bertolak belakang dengan nuansa malam hari yang sunyi dan melankolis.',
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
                'is_correct' => false,
                'feedback_title' => 'Nuansa Terlalu Fantasi! (+0 Poin)',
                'feedback_message' => 'Cahaya ungu lebih menonjolkan atmosfer magis, mistis, atau fantasi kerajaan daripada ketenangan malam hari yang emosional dan melankolis.',
            ],
            'HIJAU' => [
                'code' => 'HIJAU',
                'name' => 'Hijau',
                'mood' => 'Alami / Mencekam',
                'dot_hex' => '#22c55e',
                'beam_rgba_top' => 'rgba(34, 197, 94, 0.48)',
                'beam_rgba_mid' => 'rgba(34, 197, 94, 0.20)',
                'beam_rgba_bot' => 'rgba(34, 197, 94, 0.06)',
                'glow_rgba' => 'rgba(34, 197, 94, 0.50)',
                'border_hex' => '#4ade80',
                'top_badge' => 'Suasana Aktif: Alami & Mencekam (Hijau)',
                'filter_badge' => 'Filter: Hijau (Mencekam)',
                'is_correct' => false,
                'feedback_title' => 'Warna Wajah Aktor Terdistorsi! (+0 Poin)',
                'feedback_message' => 'Cahaya hijau pada drama manusia sering menimbulkan kesan horor, sakit, atau mencekam, bukan suasana haru yang melankolis.',
            ],
        ];
    }

    /**
     * Mengambil sesi aktif (in_progress) atau sesi terbaru yang baru saja diselesaikan siswa.
     */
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

    /**
     * Menghitung ulang total skor & rata-rata akurasi sesi dari database.
     */
    private function recalculateSessionStats(GameSession $session, int $userId, bool $markCompleted = false): void
    {
        $allMissionProgress = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $userId)
            ->get();

        $totalScore = $allMissionProgress->sum('score');
        $answeredMissions = $allMissionProgress->filter(fn ($m) => !is_null($m->answer_data));
        $avgAccuracy = $answeredMissions->count() > 0
            ? (int) round($answeredMissions->avg('accuracy'))
            : 0;

        $updatePayload = [
            'total_score' => $totalScore,
            'accuracy_percentage' => $avgAccuracy,
        ];

        if ($markCompleted) {
            $updatePayload['status'] = 'completed';
            $updatePayload['completed_at'] = now();
        }

        $session->update($updatePayload);
    }

    /**
     * Menampilkan halaman Misi 1: Menentukan Ukuran Panggung.
     */
    public function showMisi1(): View
    {
        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $misi1 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 1)
            ->firstOrFail();

        $options = $this->getMisi1Options();
        $savedAnswer = $misi1->answer_data ?? null;
        $selectedCode = $savedAnswer['selected_option'] ?? null;

        return view('siswa.misi1', [
            'user' => $user,
            'session' => $session,
            'misi1' => $misi1,
            'options' => $options,
            'selectedCode' => $selectedCode,
            'savedAnswer' => $savedAnswer,
        ]);
    }

    /**
     * Memproses & menyimpan jawaban siswa pada Misi 1.
     */
    public function submitMisi1(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'option' => ['required', 'in:A,B,C,D'],
        ], [
            'option.required' => 'Silakan pilih salah satu opsi ukuran set terlebih dahulu.',
            'option.in' => 'Pilihan opsi tidak valid.',
        ]);

        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);
        $options = $this->getMisi1Options();
        $chosen = $options[$validated['option']];

        $alreadyCompleted = false;

        DB::transaction(function () use ($user, $session, $chosen, &$alreadyCompleted) {
            $misi1 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 1)
                ->lockForUpdate()
                ->firstOrFail();

            if ($misi1->status === 'completed') {
                $alreadyCompleted = true;
                return;
            }

            $isCorrect = $chosen['is_correct'];
            $earnedScore = $isCorrect ? 100 : 0;
            $accuracy = $isCorrect ? 100 : 0;

            $misi1->update([
                'status' => $isCorrect ? 'completed' : 'in_progress',
                'score' => $earnedScore,
                'accuracy' => $accuracy,
                'answer_data' => [
                    'selected_option' => $chosen['code'],
                    'option_name' => $chosen['name'],
                    'dimension' => $chosen['dimension'],
                    'is_correct' => $isCorrect,
                    'feedback_title' => $chosen['feedback_title'],
                    'feedback_message' => $chosen['feedback_message'],
                    'answered_at' => now()->toDateTimeString(),
                ],
                'completed_at' => $isCorrect ? now() : null,
            ]);

            if ($isCorrect) {
                $misi2 = MissionProgress::where('game_session_id', $session->id)
                    ->where('user_id', $user->id)
                    ->where('mission_number', 2)
                    ->first();

                if ($misi2 && $misi2->status === 'locked') {
                    $misi2->update(['status' => 'in_progress']);
                }
            }

            $this->recalculateSessionStats($session, $user->id);
        });

        if ($alreadyCompleted) {
            return redirect()->route('siswa.misi1')->with('info', 'Misi 1 sudah selesai dan jawaban tidak dapat diubah lagi.');
        }

        return redirect()->route('siswa.misi1');
    }

    /**
     * Menampilkan halaman Misi 2: Mengatur Posisi Aktor (Blocking).
     */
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
                'mission_lock' => 'Kamu harus menyelesaikan Misi 1: Ukuran Set dengan benar terlebih dahulu sebelum mengakses Misi 2!',
            ]);
        }

        $misi2 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 2)
            ->firstOrFail();

        $options = $this->getMisi2Options();
        $savedAnswer = $misi2->answer_data ?? null;
        $selectedCode = $savedAnswer['selected_option'] ?? null;

        return view('siswa.misi2', [
            'user' => $user,
            'session' => $session,
            'misi2' => $misi2,
            'options' => $options,
            'selectedCode' => $selectedCode,
            'savedAnswer' => $savedAnswer,
        ]);
    }

    /**
     * Memproses & menyimpan jawaban siswa pada Misi 2.
     */
    public function submitMisi2(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'option' => ['required', 'in:A,B,C,D,E,F,G,H'],
        ], [
            'option.required' => 'Silakan pilih salah satu tata letak posisi aktor (A–H) terlebih dahulu.',
            'option.in' => 'Pilihan tata letak tidak valid.',
        ]);

        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $misi1 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 1)
            ->first();

        if (!$misi1 || $misi1->status !== 'completed') {
            return redirect()->route('siswa.misi1')->withErrors([
                'mission_lock' => 'Selesaikan Misi 1 terlebih dahulu sebelum mengirim jawaban Misi 2.',
            ]);
        }

        $options = $this->getMisi2Options();
        $chosen = $options[$validated['option']];
        $alreadyCompleted = false;

        DB::transaction(function () use ($user, $session, $chosen, &$alreadyCompleted) {
            $misi2 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 2)
                ->lockForUpdate()
                ->firstOrFail();

            if ($misi2->status === 'completed') {
                $alreadyCompleted = true;
                return;
            }

            $isCorrect = $chosen['is_correct'];
            $earnedScore = $isCorrect ? 100 : 0;
            $accuracy = $isCorrect ? 100 : 0;

            $misi2->update([
                'status' => $isCorrect ? 'completed' : 'in_progress',
                'score' => $earnedScore,
                'accuracy' => $accuracy,
                'answer_data' => [
                    'selected_option' => $chosen['code'],
                    'option_name' => $chosen['name'],
                    'badge_label' => $chosen['badge_label'],
                    'is_correct' => $isCorrect,
                    'feedback_title' => $chosen['feedback_title'],
                    'feedback_message' => $chosen['feedback_message'],
                    'answered_at' => now()->toDateTimeString(),
                ],
                'completed_at' => $isCorrect ? now() : null,
            ]);

            if ($isCorrect) {
                $misi3 = MissionProgress::where('game_session_id', $session->id)
                    ->where('user_id', $user->id)
                    ->where('mission_number', 3)
                    ->first();

                if ($misi3 && $misi3->status === 'locked') {
                    $misi3->update(['status' => 'in_progress']);
                }
            }

            $this->recalculateSessionStats($session, $user->id);
        });

        if ($alreadyCompleted) {
            return redirect()->route('siswa.misi2')->with('info', 'Misi 2 sudah selesai dan jawaban tidak dapat diubah lagi.');
        }

        return redirect()->route('siswa.misi2');
    }

    /**
     * Menampilkan halaman Misi 3: Memilih Jenis Lampu Panggung.
     */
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
                'mission_lock' => 'Kamu harus menyelesaikan Misi 1 dan Misi 2 terlebih dahulu sebelum mengakses Misi 3!',
            ]);
        }

        $misi2 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 2)
            ->first();

        if (!$misi2 || $misi2->status !== 'completed') {
            return redirect()->route('siswa.misi2')->withErrors([
                'mission_lock' => 'Kamu harus menyelesaikan Misi 2: Blocking Aktor dengan benar terlebih dahulu sebelum melanjutkan ke Misi 3!',
            ]);
        }

        $misi3 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 3)
            ->firstOrFail();

        $options = $this->getMisi3Options();
        $savedAnswer = $misi3->answer_data ?? null;
        $selectedCode = $savedAnswer['selected_option'] ?? null;

        $setLabel = $misi1->answer_data['option_name'] ?? 'Set Sedang';
        $blockingLabel = 'Formasi ' . ($misi2->answer_data['option_name'] ?? 'Segitiga');

        return view('siswa.misi3', [
            'user' => $user,
            'session' => $session,
            'misi3' => $misi3,
            'options' => $options,
            'selectedCode' => $selectedCode,
            'savedAnswer' => $savedAnswer,
            'activeStageSummary' => "Panggung Aktif: {$setLabel} + {$blockingLabel}",
        ]);
    }

    /**
     * Memproses & menyimpan jawaban siswa pada Misi 3.
     */
    public function submitMisi3(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'option' => ['required', 'in:SPOTLIGHT,WASH'],
        ], [
            'option.required' => 'Silakan pilih salah satu jenis lampu panggung terlebih dahulu.',
            'option.in' => 'Pilihan jenis lampu tidak valid.',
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
                'mission_lock' => 'Selesaikan Misi 1 dan Misi 2 terlebih dahulu sebelum mengirim jawaban Misi 3.',
            ]);
        }

        $options = $this->getMisi3Options();
        $chosen = $options[$validated['option']];
        $alreadyCompleted = false;

        DB::transaction(function () use ($user, $session, $chosen, &$alreadyCompleted) {
            $misi3 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 3)
                ->lockForUpdate()
                ->firstOrFail();

            if ($misi3->status === 'completed') {
                $alreadyCompleted = true;
                return;
            }

            $isCorrect = $chosen['is_correct'];
            $earnedScore = $isCorrect ? 100 : 0;
            $accuracy = $isCorrect ? 100 : 0;

            $misi3->update([
                'status' => $isCorrect ? 'completed' : 'in_progress',
                'score' => $earnedScore,
                'accuracy' => $accuracy,
                'answer_data' => [
                    'selected_option' => $chosen['code'],
                    'option_title' => $chosen['title'],
                    'mode_badge' => $chosen['mode_badge'],
                    'is_correct' => $isCorrect,
                    'feedback_title' => $chosen['feedback_title'],
                    'feedback_message' => $chosen['feedback_message'],
                    'answered_at' => now()->toDateTimeString(),
                ],
                'completed_at' => $isCorrect ? now() : null,
            ]);

            if ($isCorrect) {
                $misi4 = MissionProgress::where('game_session_id', $session->id)
                    ->where('user_id', $user->id)
                    ->where('mission_number', 4)
                    ->first();

                if ($misi4 && $misi4->status === 'locked') {
                    $misi4->update(['status' => 'in_progress']);
                }
            }

            $this->recalculateSessionStats($session, $user->id);
        });

        if ($alreadyCompleted) {
            return redirect()->route('siswa.misi3')->with('info', 'Misi 3 sudah selesai dan jawaban tidak dapat diubah lagi.');
        }

        return redirect()->route('siswa.misi3');
    }

    /**
     * Menampilkan halaman Misi 4: Menentukan Warna Lampu Panggung.
     */
    public function showMisi4(): View|RedirectResponse
    {
        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        $completedMissions = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->whereIn('mission_number', [1, 2, 3])
            ->where('status', 'completed')
            ->pluck('mission_number')
            ->all();

        if (!in_array(1, $completedMissions, true)) {
            return redirect()->route('siswa.misi1')->withErrors([
                'mission_lock' => 'Kamu harus menyelesaikan Misi 1, 2, dan 3 terlebih dahulu sebelum mengakses Misi 4!',
            ]);
        }

        if (!in_array(2, $completedMissions, true)) {
            return redirect()->route('siswa.misi2')->withErrors([
                'mission_lock' => 'Kamu harus menyelesaikan Misi 2 dan Misi 3 terlebih dahulu sebelum mengakses Misi 4!',
            ]);
        }

        if (!in_array(3, $completedMissions, true)) {
            return redirect()->route('siswa.misi3')->withErrors([
                'mission_lock' => 'Kamu harus menyelesaikan Misi 3: Jenis Lampu dengan benar terlebih dahulu sebelum melanjutkan ke Misi 4!',
            ]);
        }

        $misi4 = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('mission_number', 4)
            ->firstOrFail();

        $options = $this->getMisi4Options();
        $savedAnswer = $misi4->answer_data ?? null;
        $selectedCode = $savedAnswer['selected_option'] ?? null;

        return view('siswa.misi4', [
            'user' => $user,
            'session' => $session,
            'misi4' => $misi4,
            'options' => $options,
            'selectedCode' => $selectedCode,
            'savedAnswer' => $savedAnswer,
        ]);
    }

    /**
     * Memproses & menyimpan jawaban siswa pada Misi 4.
     */
    public function submitMisi4(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'option' => ['required', 'in:MERAH,BIRU,KUNING,UNGU,HIJAU'],
        ], [
            'option.required' => 'Silakan pilih salah satu warna lampu panggung terlebih dahulu.',
            'option.in' => 'Pilihan warna lampu tidak valid.',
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
                'mission_lock' => 'Selesaikan Misi 1, 2, dan 3 terlebih dahulu sebelum mengirim jawaban Misi 4.',
            ]);
        }

        $options = $this->getMisi4Options();
        $chosen = $options[$validated['option']];
        $alreadyCompleted = false;

        DB::transaction(function () use ($user, $session, $chosen, &$alreadyCompleted) {
            $misi4 = MissionProgress::where('game_session_id', $session->id)
                ->where('user_id', $user->id)
                ->where('mission_number', 4)
                ->lockForUpdate()
                ->firstOrFail();

            if ($misi4->status === 'completed') {
                $alreadyCompleted = true;
                return;
            }

            $isCorrect = $chosen['is_correct'];
            $earnedScore = $isCorrect ? 100 : 0;
            $accuracy = $isCorrect ? 100 : 0;

            $misi4->update([
                'status' => $isCorrect ? 'completed' : 'in_progress',
                'score' => $earnedScore,
                'accuracy' => $accuracy,
                'answer_data' => [
                    'selected_option' => $chosen['code'],
                    'color_name' => $chosen['name'],
                    'mood' => $chosen['mood'],
                    'filter_badge' => $chosen['filter_badge'],
                    'is_correct' => $isCorrect,
                    'feedback_title' => $chosen['feedback_title'],
                    'feedback_message' => $chosen['feedback_message'],
                    'answered_at' => now()->toDateTimeString(),
                ],
                'completed_at' => $isCorrect ? now() : null,
            ]);

            $this->recalculateSessionStats($session, $user->id, $isCorrect);
        });

        if ($alreadyCompleted) {
            return redirect()->route('siswa.misi4')->with('info', 'Misi 4 sudah selesai dan jawaban tidak dapat diubah lagi.');
        }

        return redirect()->route('siswa.misi4');
    }

    /**
     * Menampilkan Halaman Hasil Akhir Permainan dari database (wajib Misi 1–4 selesai & milik sesi siswa).
     */
    public function showHasilAkhir(): View|RedirectResponse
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
                    'mission_lock' => "Kamu harus menyelesaikan seluruh Misi 1 sampai Misi 4 sebelum membuka halaman Hasil Akhir! (Misi {$missionNo} belum selesai)",
                ]);
            }
        }

        $totalEarnedScore = (int) $progressRecords->sum('score');
        $maxPossibleScore = 400;
        $finalGrade = $maxPossibleScore > 0
            ? (int) round(($totalEarnedScore / $maxPossibleScore) * 100)
            : 0;
        $accuracy = (int) round($progressRecords->avg('accuracy'));

        if ($finalGrade >= 90) {
            $statusBadge = 'LULUS — SANGAT BAIK';
            $awardTitle = 'Sutradara Terbaik';
            $appreciationText = 'Selamat! Kamu telah menyelesaikan seluruh rangkaian persiapan panggung berbasis STEAM dengan keputusan penyutradaraan yang sangat presisi.';
        } elseif ($finalGrade >= 75) {
            $statusBadge = 'LULUS — BAIK';
            $awardTitle = 'Sutradara Andal';
            $appreciationText = 'Kerja bagus! Kamu berhasil menata proporsi panggung, blocking aktor, dan pencahayaan teater berbasis prinsip STEAM dengan baik.';
        } else {
            $statusBadge = 'SELESAI — PERLU LATIHAN';
            $awardTitle = 'Sutradara Muda';
            $appreciationText = 'Kamu telah menyelesaikan seluruh rangkaian Misi 1–4. Tinjau kembali hasil setiap misi dan lanjutkan ke refleksi pembelajaran.';
        }

        $m1Data = $progressRecords->get(1)->answer_data ?? [];
        $m2Data = $progressRecords->get(2)->answer_data ?? [];
        $m3Data = $progressRecords->get(3)->answer_data ?? [];
        $m4Data = $progressRecords->get(4)->answer_data ?? [];

        $missionBreakdown = [
            [
                'number' => 1,
                'title' => 'MISI 1 — Ukuran Set',
                'steam_tag' => 'Math & Engineering',
                'choice_summary' => isset($m1Data['option_name'], $m1Data['dimension'])
                    ? "{$m1Data['option_name']} ({$m1Data['dimension']})"
                    : ($m1Data['option_name'] ?? 'Set Sedang (6m x 4m)'),
                'score' => (int) $progressRecords->get(1)->score,
            ],
            [
                'number' => 2,
                'title' => 'MISI 2 — Blocking Aktor',
                'steam_tag' => 'Arts & Engineering',
                'choice_summary' => isset($m2Data['selected_option'], $m2Data['option_name'])
                    ? "Opsi {$m2Data['selected_option']} (Formasi {$m2Data['option_name']})"
                    : ($m2Data['badge_label'] ?? 'Opsi C (Formasi Segitiga)'),
                'score' => (int) $progressRecords->get(2)->score,
            ],
            [
                'number' => 3,
                'title' => 'MISI 3 — Jenis Lampu',
                'steam_tag' => 'Science & Engineering',
                'choice_summary' => ($m3Data['selected_option'] ?? 'SPOTLIGHT') === 'SPOTLIGHT'
                    ? 'Spotlight (Lampu Fokus)'
                    : 'Wash Light (Lampu Sebar)',
                'score' => (int) $progressRecords->get(3)->score,
            ],
            [
                'number' => 4,
                'title' => 'MISI 4 — Warna Lampu',
                'steam_tag' => 'Science & Arts',
                'choice_summary' => isset($m4Data['color_name'])
                    ? "{$m4Data['color_name']} (Suasana Malam)"
                    : 'Biru (Suasana Malam)',
                'score' => (int) $progressRecords->get(4)->score,
            ],
        ];

        return view('siswa.hasil', [
            'user' => $user,
            'session' => $session,
            'totalEarnedScore' => $totalEarnedScore,
            'maxPossibleScore' => $maxPossibleScore,
            'finalGrade' => $finalGrade,
            'accuracy' => $accuracy,
            'statusBadge' => $statusBadge,
            'awardTitle' => $awardTitle,
            'appreciationText' => $appreciationText,
            'missionBreakdown' => $missionBreakdown,
        ]);
    }

    /**
     * Menampilkan Halaman Refleksi Siswa (wajib Misi 1–4 selesai & milik sesi siswa).
     */
    public function showRefleksi(): View|RedirectResponse
    {
        $user = Auth::user();
        $session = $this->getCurrentOrLatestSession($user->id);

        // Pastikan seluruh Misi 1–4 milik siswa pada sesi ini telah selesai
        $progressRecords = MissionProgress::where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->whereIn('mission_number', [1, 2, 3, 4])
            ->get()
            ->keyBy('mission_number');

        for ($missionNo = 1; $missionNo <= 4; $missionNo++) {
            $record = $progressRecords->get($missionNo);
            if (!$record || $record->status !== 'completed') {
                return redirect()->route("siswa.misi{$missionNo}")->withErrors([
                    'mission_lock' => "Kamu harus menyelesaikan seluruh Misi 1 sampai Misi 4 sebelum membuka halaman Refleksi! (Misi {$missionNo} belum selesai)",
                ]);
            }
        }

        // Ambil refleksi yang sudah tersimpan milik siswa untuk sesi ini (jika sudah pernah dikirim)
        $existingReflection = Reflection::where('user_id', $user->id)
            ->where('game_session_id', $session->id)
            ->first();

        $totalEarnedScore = (int) $progressRecords->sum('score');
        $finalGrade = (int) round(($totalEarnedScore / 400) * 100);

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
                'choice_badge' => isset($m1Data['option_name'], $m1Data['dimension'])
                    ? "Pilihanmu: {$m1Data['option_name']} ({$m1Data['dimension']})"
                    : 'Pilihanmu: Set Sedang (6m x 4m)',
                'title' => 'MISI 1: UKURAN SET',
                'question' => 'Mengapa kamu memilih ukuran properti tersebut dibandingkan pilihan ukuran lainnya?',
                'placeholder' => 'Ketik alasanmu memilih ukuran set properti di sini...',
                'saved_text' => $existingReflection?->misi1_reflection,
            ],
            [
                'number' => 2,
                'field' => 'misi2_reflection',
                'badge_label' => 'MISI 2',
                'steam_tag' => 'Arts & Engineering',
                'choice_badge' => isset($m2Data['selected_option'], $m2Data['option_name'])
                    ? "Pilihanmu: Opsi {$m2Data['selected_option']} ({$m2Data['option_name']})"
                    : 'Pilihanmu: Opsi C (Segitiga)',
                'title' => 'MISI 2: BLOCKING AKTOR',
                'question' => 'Apa pertimbanganmu dalam menentukan formasi posisi aktor tersebut di atas panggung?',
                'placeholder' => 'Ketik pertimbanganmu dalam mengatur posisi aktor di sini...',
                'saved_text' => $existingReflection?->misi2_reflection,
            ],
            [
                'number' => 3,
                'field' => 'misi3_reflection',
                'badge_label' => 'MISI 3',
                'steam_tag' => 'Science & Engineering',
                'choice_badge' => ($m3Data['selected_option'] ?? 'SPOTLIGHT') === 'SPOTLIGHT'
                    ? 'Pilihanmu: Spotlight'
                    : 'Pilihanmu: Wash Light',
                'title' => 'MISI 3: JENIS LAMPU',
                'question' => 'Mengapa jenis pencahayaan tersebut paling sesuai untuk adegan pada Misi 3?',
                'placeholder' => 'Ketik alasanmu memilih jenis lampu panggung di sini...',
                'saved_text' => $existingReflection?->misi3_reflection,
            ],
            [
                'number' => 4,
                'field' => 'misi4_reflection',
                'badge_label' => 'MISI 4',
                'steam_tag' => 'Science & Arts',
                'choice_badge' => isset($m4Data['color_name'])
                    ? "Pilihanmu: {$m4Data['color_name']}"
                    : 'Pilihanmu: Biru',
                'title' => 'MISI 4: WARNA LAMPU',
                'question' => 'Bagaimana pengaruh warna cahaya yang kamu pilih terhadap suasana adegan?',
                'placeholder' => 'Ketik penjelasanmu mengenai pengaruh warna cahaya di sini...',
                'saved_text' => $existingReflection?->misi4_reflection,
            ],
        ];

        return view('siswa.refleksi', [
            'user' => $user,
            'session' => $session,
            'finalGrade' => $finalGrade,
            'reflectionCards' => $reflectionCards,
            'existingReflection' => $existingReflection,
        ]);
    }

    /**
     * Memproses & menyimpan refleksi siswa ke database (1 kali per sesi permainan).
     */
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

        // Pastikan seluruh Misi 1–4 pada sesi milik siswa ini sudah selesai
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

        // Cegah pengiriman refleksi berulang kali untuk sesi permainan yang sama
        $alreadySubmitted = Reflection::where('user_id', $user->id)
            ->where('game_session_id', $session->id)
            ->exists();

        if ($alreadySubmitted) {
            return redirect()->route('siswa.refleksi')->with('info', 'Refleksi untuk sesi permainan ini sudah pernah dikirim dan tidak dapat dikirim ulang.');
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

        return redirect()->route('siswa.refleksi')->with('reflection_saved', 'Refleksi pembelajaran berhasil disimpan dan dikirim kepada guru!');
    }
}
