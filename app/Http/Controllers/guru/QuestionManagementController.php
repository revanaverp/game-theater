<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\MissionQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuestionManagementController extends Controller
{
    public static function defaultQuestions(): array
    {
        return [
            1 => [
                'mission_number' => 1,
                'title' => 'MISI 1 — MENENTUKAN UKURAN SET',
                'question_text' => 'Ukuran panggung utama adalah 10m × 6m (60 m²). Pilih ukuran set properti yang proporsional agar tetap menyisakan ruang gerak aktor yang cukup dan aman!',
                'points' => 100,
                'correct_option' => 'B',
                'options_data' => [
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
                ],
            ],
            2 => [
                'mission_number' => 2,
                'title' => 'MISI 2 — MENGATUR POSISI AKTOR (BLOCKING)',
                'question_text' => 'Atur tata letak 3 aktor di atas panggung agar komposisi visual seimbang, fokus mengarah ke pusat adegan, dan garis pandang penonton tetap terbuka.',
                'points' => 100,
                'correct_option' => 'C',
                'options_data' => [
                    'A' => [
                        'code' => 'A',
                        'name' => 'Sejajar',
                        'badge_label' => 'Opsi A: Formasi Sejajar',
                        'actors' => [['x' => 28, 'y' => 52], ['x' => 50, 'y' => 52], ['x' => 72, 'y' => 52]],
                        'is_correct' => false,
                        'feedback_title' => 'Komposisi Terlalu Kaku! (+0 Poin)',
                        'feedback_message' => 'Formasi Sejajar (Opsi A) membuat ketiga aktor berdiri dalam satu garis datar di area Center sehingga menghilangkan kedalaman visual panggung.',
                    ],
                    'B' => [
                        'code' => 'B',
                        'name' => 'Diagonal',
                        'badge_label' => 'Opsi B: Formasi Diagonal',
                        'actors' => [['x' => 30, 'y' => 26], ['x' => 50, 'y' => 52], ['x' => 72, 'y' => 76]],
                        'is_correct' => false,
                        'feedback_title' => 'Kurang Seimbang! (+0 Poin)',
                        'feedback_message' => 'Formasi Diagonal (Opsi B) mengarahkan fokus hanya ke satu sisi panggung dan membuat sisi lainnya tampak kosong.',
                    ],
                    'C' => [
                        'code' => 'C',
                        'name' => 'Segitiga',
                        'badge_label' => 'Opsi C: Segitiga Seimbang',
                        'actors' => [['x' => 50, 'y' => 24], ['x' => 26, 'y' => 76], ['x' => 74, 'y' => 76]],
                        'is_correct' => true,
                        'feedback_title' => 'Komposisi Tepat! (+100 Poin)',
                        'feedback_message' => 'Formasi Segitiga (Opsi C) menciptakan kedalaman visual panggung yang harmonis, menjaga garis pandang penonton tetap terbuka, dan menonjolkan aktor utama di titik puncak.',
                    ],
                    'D' => [
                        'code' => 'D',
                        'name' => 'Terbalik',
                        'badge_label' => 'Opsi D: Segitiga Terbalik',
                        'actors' => [['x' => 50, 'y' => 76], ['x' => 26, 'y' => 26], ['x' => 74, 'y' => 26]],
                        'is_correct' => false,
                        'feedback_title' => 'Garis Pandang Terhalang! (+0 Poin)',
                        'feedback_message' => 'Formasi Terbalik (Opsi D) menempatkan aktor di tengah depan yang berisiko menghalangi pandangan penonton ke bagian tengah panggung.',
                    ],
                    'E' => [
                        'code' => 'E',
                        'name' => 'Melingkar',
                        'badge_label' => 'Opsi E: Formasi Melingkar',
                        'actors' => [['x' => 50, 'y' => 32], ['x' => 34, 'y' => 64], ['x' => 66, 'y' => 64]],
                        'is_correct' => false,
                        'feedback_title' => 'Aktor Membelakangi Penonton! (+0 Poin)',
                        'feedback_message' => 'Formasi Melingkar rapat (Opsi E) membuat aktor saling berhadapan dalam lingkaran sempit sehingga ekspresi wajah tertutup dari arah penonton.',
                    ],
                    'F' => [
                        'code' => 'F',
                        'name' => 'Sisi Kiri',
                        'badge_label' => 'Opsi F: Menumpuk Sisi Kiri',
                        'actors' => [['x' => 24, 'y' => 28], ['x' => 34, 'y' => 52], ['x' => 24, 'y' => 76]],
                        'is_correct' => false,
                        'feedback_title' => 'Panggung Tidak Seimbang! (+0 Poin)',
                        'feedback_message' => 'Penempatan seluruh aktor di Sisi Kiri (Opsi F) membuat area kanan panggung kosong dan mengganggu keseimbangan visual.',
                    ],
                    'G' => [
                        'code' => 'G',
                        'name' => 'Formasi V',
                        'badge_label' => 'Opsi G: Formasi V Terbuka',
                        'actors' => [['x' => 50, 'y' => 64], ['x' => 22, 'y' => 26], ['x' => 78, 'y' => 26]],
                        'is_correct' => false,
                        'feedback_title' => 'Jarak Dialog Terlalu Jauh! (+0 Poin)',
                        'feedback_message' => 'Formasi V (Opsi G) menarik dua aktor terlalu jauh ke sudut belakang panggung sehingga interaksi dialog tiga arah kurang fokus.',
                    ],
                    'H' => [
                        'code' => 'H',
                        'name' => 'Asimetris',
                        'badge_label' => 'Opsi H: Formasi Asimetris',
                        'actors' => [['x' => 62, 'y' => 26], ['x' => 24, 'y' => 68], ['x' => 76, 'y' => 52]],
                        'is_correct' => false,
                        'feedback_title' => 'Fokus Adegan Tersebar! (+0 Poin)',
                        'feedback_message' => 'Formasi Asimetris (Opsi H) belum membentuk segitiga seimbang yang mengarahkan titik fokus penonton secara harmonis.',
                    ],
                ],
            ],
            3 => [
                'mission_number' => 3,
                'title' => 'MISI 3 — MEMILIH JENIS LAMPU PANGGUNG',
                'question_text' => 'Pada adegan monolog puncak, sutradara ingin memusatkan perhatian penonton hanya pada Aktor Utama. Pilih jenis lampu panggung yang paling sesuai!',
                'points' => 100,
                'correct_option' => 'SPOTLIGHT',
                'options_data' => [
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
                ],
            ],
            4 => [
                'mission_number' => 4,
                'title' => 'MISI 4 — MENENTUKAN WARNA LAMPU',
                'question_text' => 'Adegan penutup berlangsung pada malam hari yang sunyi dan menyentuh emosi (melankolis). Pilih warna lampu panggung yang paling tepat untuk membangun suasana tersebut!',
                'points' => 100,
                'correct_option' => 'BIRU',
                'options_data' => [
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
                ],
            ],
        ];
    }

    public static function ensureSeeded(): void
    {
        if (MissionQuestion::count() === 0) {
            foreach (self::defaultQuestions() as $item) {
                MissionQuestion::create($item);
            }
        }
    }

    public function index(Request $request): View
    {
        self::ensureSeeded();

        $questions = MissionQuestion::orderBy('mission_number')->get();
        $selectedMissionNumber = $request->integer('misi', 1);
        if (!in_array($selectedMissionNumber, [1, 2, 3, 4], true)) {
            $selectedMissionNumber = 1;
        }

        $activeQuestion = $questions->firstWhere('mission_number', $selectedMissionNumber) ?? $questions->first();

        return view('guru.soal.index', [
            'questions' => $questions,
            'activeQuestion' => $activeQuestion,
        ]);
    }

    public function update(Request $request, MissionQuestion $soal): RedirectResponse
    {
        $options = $soal->options_data ?? [];
        $validCodes = array_keys($options);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'question_text' => ['required', 'string', 'max:1000'],
            'points' => ['required', 'integer', 'min:10', 'max:1000'],
            'correct_option' => ['required', 'string', Rule::in($validCodes)],
            'option_labels' => ['nullable', 'array'],
            'option_labels.*' => ['nullable', 'string', 'max:120'],
            'option_feedback_messages' => ['nullable', 'array'],
            'option_feedback_messages.*' => ['nullable', 'string', 'max:600'],
        ], [
            'title.required' => 'Judul misi/soal wajib diisi.',
            'question_text.required' => 'Teks pertanyaan soal wajib diisi.',
            'points.required' => 'Bobot poin wajib diisi.',
            'points.min' => 'Bobot poin minimal 10.',
            'points.max' => 'Bobot poin maksimal 1000.',
            'correct_option.required' => 'Kunci jawaban wajib dipilih.',
            'correct_option.in' => 'Kunci jawaban tidak sesuai dengan opsi misi ini.',
        ]);

        $newPoints = (int) $validated['points'];
        $newCorrect = $validated['correct_option'];
        $labels = $validated['option_labels'] ?? [];
        $feedbackMsgs = $validated['option_feedback_messages'] ?? [];

        foreach ($options as $code => &$opt) {
            $isCorrectOpt = ($code === $newCorrect);
            $opt['is_correct'] = $isCorrectOpt;

            if (!empty($labels[$code])) {
                if (isset($opt['name'])) {
                    $opt['name'] = trim($labels[$code]);
                } elseif (isset($opt['title'])) {
                    $opt['title'] = trim($labels[$code]);
                }
            }

            if (!empty($feedbackMsgs[$code])) {
                $opt['feedback_message'] = trim($feedbackMsgs[$code]);
            }

            $opt['feedback_title'] = $isCorrectOpt
                ? "Jawaban Tepat! (+{$newPoints} Poin)"
                : "Kurang Tepat! (+0 Poin)";
        }
        unset($opt);

        $soal->update([
            'title' => trim($validated['title']),
            'question_text' => trim($validated['question_text']),
            'points' => $newPoints,
            'correct_option' => $newCorrect,
            'options_data' => $options,
        ]);

        return redirect()
            ->route('guru.soal.index', ['misi' => $soal->mission_number])
            ->with('status', "Soal & kunci jawaban Misi {$soal->mission_number} berhasil diperbarui.");
    }
}
