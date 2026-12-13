<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameResultController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $classFilter = trim((string) $request->input('kelas', ''));
        $statusFilter = trim((string) $request->input('status', ''));

        $sessionsQuery = GameSession::with(['user', 'missionProgresses', 'reflection'])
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
            ->orderByDesc('updated_at');

        $allMatching = $sessionsQuery->get();

        $rows = $allMatching->map(function (GameSession $session) {
            $progressMap = $session->missionProgresses->keyBy('mission_number');

            $missionScores = [];
            $missionStatuses = [];
            $missionChoices = [];
            $completedCount = 0;

            for ($m = 1; $m <= 4; $m++) {
                $mp = $progressMap->get($m);
                $st = $mp?->status ?? 'locked';
                $sc = (int) ($mp?->score ?? 0);
                $ans = $mp?->answer_data ?? [];

                if ($st === 'completed') {
                    $completedCount++;
                }

                $missionScores[$m] = $sc;
                $missionStatuses[$m] = $st;
                $missionChoices[$m] = $ans['selected_option'] ?? ($ans['option_name'] ?? ($ans['color_name'] ?? '-'));
            }

            $totalScore = (int) ($session->total_score ?? array_sum($missionScores));
            $finalGrade = min(100, (int) round(($totalScore / 400) * 100));
            $isCompletedAll = ($completedCount === 4) || ($session->status === 'completed');

            return [
                'session_id' => $session->id,
                'session_number' => $session->session_number,
                'student_name' => $session->user?->name ?? 'Siswa',
                'username' => $session->user?->username ?? '-',
                'class_label' => $session->user?->kelas ?: 'Umum',
                'mission_scores' => $missionScores,
                'mission_statuses' => $missionStatuses,
                'mission_choices' => $missionChoices,
                'completed_count' => $completedCount,
                'is_completed_all' => $isCompletedAll,
                'session_status' => $session->status,
                'total_score' => $totalScore,
                'final_grade' => $finalGrade,
                'accuracy' => (int) round($session->accuracy_percentage ?? 0),
                'has_reflection' => $session->reflection !== null,
                'completed_at' => $session->completed_at,
                'updated_at' => $session->updated_at,
            ];
        });

        if ($statusFilter === 'tuntas') {
            $rows = $rows->where('is_completed_all', true)->values();
        } elseif ($statusFilter === 'berjalan') {
            $rows = $rows->where('is_completed_all', false)->values();
        }

        $totalSessions = $rows->count();
        $completedSessionsCount = $rows->where('is_completed_all', true)->count();
        $avgGrade = $totalSessions > 0 ? round($rows->avg('final_grade'), 1) : 0;
        $avgAccuracy = $totalSessions > 0 ? round($rows->avg('accuracy'), 1) : 0;

        $classList = GameSession::with('user')
            ->whereHas('user', fn ($q) => $q->where('role', 'siswa'))
            ->get()
            ->map(fn ($s) => $s->user?->kelas)
            ->filter(fn ($k) => !is_null($k) && trim((string) $k) !== '')
            ->unique()
            ->sort()
            ->values();

        return view('guru.hasil.index', [
            'rows' => $rows,
            'totalSessions' => $totalSessions,
            'completedSessionsCount' => $completedSessionsCount,
            'avgGrade' => $avgGrade,
            'avgAccuracy' => $avgAccuracy,
            'classList' => $classList,
            'search' => $search,
            'classFilter' => $classFilter,
            'statusFilter' => $statusFilter,
        ]);
    }
}
