<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\MissionQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionManagementController extends Controller
{
    public static function defaultBriefs(): array
    {
        return [
            1 => [
                'title' => 'MISI 1 — KUSTOMISASI UKURAN SET PANGGUNG',
                'question_text' => 'Panggung utama berukuran 10m × 6m (60 m²). Pilih preset atau atur sendiri lebar dan kedalaman set properti sesuai konsep pertunjukanmu!',
                'points' => 0,
                'correct_option' => 'CUSTOM',
                'options_data' => [],
            ],
            2 => [
                'title' => 'MISI 2 — KUSTOMISASI POSISI AKTOR (BLOCKING)',
                'question_text' => 'Atur posisi ketiga aktor di atas panggung secara bebas dengan menggeser titik aktor pada panggung atau memilih template formasi dasar lalu menyesuaikannya.',
                'points' => 0,
                'correct_option' => 'CUSTOM',
                'options_data' => [],
            ],
            3 => [
                'title' => 'MISI 3 — KUSTOMISASI JENIS & ARAH LAMPU PANGGUNG',
                'question_text' => 'Pilih teknik pencahayaan (Spotlight Fokus atau Wash Light Sebar) serta atur arah fokus sorot dan intensitas cahaya untuk mendukung adeganmu!',
                'points' => 0,
                'correct_option' => 'CUSTOM',
                'options_data' => [],
            ],
            4 => [
                'title' => 'MISI 4 — KUSTOMISASI WARNA LAMPU & SUASANA ADEGAN',
                'question_text' => 'Pilih palet warna atau tentukan warna filter lampu panggungmu sendiri serta tuliskan suasana dramatik yang ingin kamu bangun!',
                'points' => 0,
                'correct_option' => 'CUSTOM',
                'options_data' => [],
            ],
        ];
    }

    public static function ensureSeeded(): void
    {
        foreach (self::defaultBriefs() as $missionNo => $data) {
            MissionQuestion::firstOrCreate(
                ['mission_number' => $missionNo],
                $data
            );
        }
    }

    public function index(): View
    {
        self::ensureSeeded();

        $briefs = MissionQuestion::orderBy('mission_number')->get();

        return view('guru.soal.index', [
            'briefs' => $briefs,
        ]);
    }

    public function update(Request $request, MissionQuestion $soal): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'question_text' => ['required', 'string', 'max:1000'],
        ], [
            'title.required' => 'Judul tahap misi wajib diisi.',
            'question_text.required' => 'Instruksi/brief skenario misi wajib diisi.',
        ]);

        $soal->update([
            'title' => trim($validated['title']),
            'question_text' => trim($validated['question_text']),
            'points' => 0,
            'correct_option' => 'CUSTOM',
        ]);

        return back()->with('status', "Brief skenario Misi {$soal->mission_number} berhasil diperbarui!");
    }
}
