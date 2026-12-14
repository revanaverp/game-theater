<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use App\Models\MissionProgress;
use App\Models\Reflection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $allSessions = GameSession::where('user_id', $user->id)
            ->orderBy('session_number')
            ->get();

        $recentSessions = $allSessions->take(-7)->values();

        $currentSession = GameSession::where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->latest('session_number')
            ->first()
            ?? $allSessions->last();

        $missionDefinitions = [
            1 => ['title' => 'MISI 1: Ukuran Set', 'subtitle' => 'Dimensi & Proporsi Panggung'],
            2 => ['title' => 'MISI 2: Blocking Aktor', 'subtitle' => 'Tata Letak Posisi Pemain'],
            3 => ['title' => 'MISI 3: Jenis Lampu', 'subtitle' => 'Teknik Fokus Pencahayaan'],
            4 => ['title' => 'MISI 4: Warna Lampu', 'subtitle' => 'Atmosfer & Suasana Adegan'],
        ];

        $progressMap = collect();
        if ($currentSession) {
            $progressMap = MissionProgress::where('game_session_id', $currentSession->id)
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('mission_number');
        }

        $missions = [];
        $completedCount = 0;

        foreach ($missionDefinitions as $number => $meta) {
            $record = $progressMap->get($number);
            $status = $record ? $record->status : ($number === 1 ? 'in_progress' : 'locked');

            if ($status === 'completed') {
                $completedCount++;
            }

            $missions[] = [
                'number' => $number,
                'title' => $meta['title'],
                'subtitle' => $meta['subtitle'],
                'status' => $status,
                'summary' => $this->extractChoiceSummary($number, $record?->answer_data),
            ];
        }

        $hasReflection = false;
        if ($currentSession) {
            $hasReflection = Reflection::where('game_session_id', $currentSession->id)
                ->where('user_id', $user->id)
                ->exists();
        }

        $latestGradedSession = GameSession::where('user_id', $user->id)
            ->whereNotNull('teacher_score')
            ->latest('graded_at')
            ->latest('session_number')
            ->first();

        return view('siswa.dashboard', [
            'user' => $user,
            'missions' => $missions,
            'completedCount' => $completedCount,
            'totalMissions' => 4,
            'currentSession' => $currentSession,
            'totalSessionsCount' => $allSessions->count(),
            'recentSessions' => $recentSessions,
            'hasReflection' => $hasReflection,
            'latestGrade' => $latestGradedSession?->teacher_score ?? $currentSession?->teacher_score,
            'latestFeedback' => $latestGradedSession?->teacher_feedback ?? $currentSession?->teacher_feedback,
        ]);
    }

    private function extractChoiceSummary(int $missionNumber, ?array $answerData): ?string
    {
        if (!$answerData) {
            return null;
        }

        return match ($missionNumber) {
            1 => trim(($answerData['option_name'] ?? 'Set Kustom') . (!empty($answerData['dimension']) ? ' (' . $answerData['dimension'] . ')' : '')),
            2 => $answerData['option_name'] ?? 'Formasi Aktor Kustom',
            3 => $answerData['option_title'] ?? 'Pencahayaan Kustom',
            4 => trim(($answerData['color_name'] ?? 'Warna Kustom') . (!empty($answerData['mood']) ? ' — ' . $answerData['mood'] : '')),
            default => null,
        };
    }

    public function startGame(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $forceRestart = $request->boolean('restart');

        if ($forceRestart) {
            GameSession::where('user_id', $user->id)
                ->where('status', 'in_progress')
                ->update(['status' => 'abandoned']);
        }

        $activeSession = GameSession::where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->first();

        if (!$activeSession) {
            DB::transaction(function () use ($user, &$activeSession) {
                $lastNumber = GameSession::where('user_id', $user->id)->max('session_number') ?? 0;

                $activeSession = GameSession::create([
                    'user_id' => $user->id,
                    'session_number' => $lastNumber + 1,
                    'total_score' => 0,
                    'accuracy_percentage' => 0,
                    'status' => 'in_progress',
                ]);

                for ($i = 1; $i <= 4; $i++) {
                    MissionProgress::create([
                        'game_session_id' => $activeSession->id,
                        'user_id' => $user->id,
                        'mission_number' => $i,
                        'status' => $i === 1 ? 'in_progress' : 'locked',
                        'score' => 0,
                        'accuracy' => 0,
                    ]);
                }
            });
        }

        return redirect()->route('siswa.misi1');
    }
}
