<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Reflection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReflectionReviewController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $classFilter = trim((string) $request->input('kelas', ''));

        $reflections = Reflection::with(['user', 'gameSession.missionProgresses'])
            ->whereHas('user', function ($q) use ($search, $classFilter) {
                $q->where('role', 'siswa');

                if ($search !== '') {
                    $like = '%' . mb_strtolower($search) . '%';
                    $q->where(function ($sub) use ($like) {
                        $sub->whereRaw('LOWER(name) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(username) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(COALESCE(kelas, "")) LIKE ?', [$like]);
                    });
                }

                if ($classFilter !== '') {
                    $q->where('kelas', $classFilter);
                }
            })
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->get();

        $items = $reflections->map(function (Reflection $ref) {
            $progressMap = $ref->gameSession
                ? $ref->gameSession->missionProgresses->keyBy('mission_number')
                : collect();

            $choices = [];
            for ($m = 1; $m <= 4; $m++) {
                $ans = $progressMap->get($m)?->answer_data ?? [];
                $choices[$m] = $ans['selected_option']
                    ?? ($ans['option_name'] ?? ($ans['color_name'] ?? '-'));
            }

            $totalScore = (int) ($ref->gameSession?->total_score ?? 0);
            $finalGrade = min(100, (int) round(($totalScore / 400) * 100));

            return [
                'id' => $ref->id,
                'student_name' => $ref->user?->name ?? 'Siswa',
                'username' => $ref->user?->username ?? '-',
                'class_label' => $ref->user?->kelas ?: 'Umum',
                'session_number' => $ref->gameSession?->session_number ?? '-',
                'final_grade' => $finalGrade,
                'choices' => $choices,
                'misi1_reflection' => $ref->misi1_reflection,
                'misi2_reflection' => $ref->misi2_reflection,
                'misi3_reflection' => $ref->misi3_reflection,
                'misi4_reflection' => $ref->misi4_reflection,
                'submitted_at' => $ref->submitted_at ?? $ref->created_at,
            ];
        });

        $classList = Reflection::with('user')
            ->whereHas('user', fn ($q) => $q->where('role', 'siswa'))
            ->get()
            ->map(fn ($r) => $r->user?->kelas)
            ->filter(fn ($k) => !is_null($k) && trim((string) $k) !== '')
            ->unique()
            ->sort()
            ->values();

        return view('guru.refleksi.index', [
            'items' => $items,
            'totalReflections' => $items->count(),
            'classList' => $classList,
            'search' => $search,
            'classFilter' => $classFilter,
        ]);
    }
}
