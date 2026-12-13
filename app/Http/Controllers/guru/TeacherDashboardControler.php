<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use App\Models\MissionProgress;
use App\Models\Reflection;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TeacherDashboardController extends Controller
{
    public function index(): View
    {
        $teacher = Auth::user();

        $students = User::where('role', 'siswa')
            ->with(['gameSessions.missionProgresses', 'reflections'])
            ->orderBy('name')
            ->get();

        $totalStudents = $students->count();

        $activeTodayCount = $students->filter(function ($student) {
            $hasSessionToday = $student->gameSessions->contains(function ($s) {
                return ($s->updated_at && $s->updated_at->isToday())
                    || ($s->completed_at && $s->completed_at->isToday());
            });
            $hasReflectionToday = $student->reflections->contains(function ($r) {
                return ($r->submitted_at && $r->submitted_at->isToday())
                    || ($r->updated_at && $r->updated_at->isToday());
            });

            return $hasSessionToday || $hasReflectionToday;
        })->count();

        $studentRows = $students->map(function ($student) {
            $latestSession = $student->gameSessions->sortByDesc('session_number')->first();

            $progressByMission = $latestSession
                ? $latestSession->missionProgresses->keyBy('mission_number')
                : collect();

            $missionBadges = [];
            $completedMissions = 0;

            for ($m = 1; $m <= 4; $m++) {
                $mp = $progressByMission->get($m);
                $status = $mp?->status ?? 'locked';
                if ($status === 'completed') {
                    $completedMissions++;
                }
                $missionBadges[$m] = $status;
            }

            $rawScore = (int) ($latestSession?->total_score ?? 0);
            $finalScore = $latestSession ? min(100, (int) round(($rawScore / 400) * 100)) : null;

            $hasReflection = $latestSession
                ? $student->reflections->where('game_session_id', $latestSession->id)->isNotEmpty()
                : $student->reflections->isNotEmpty();

            $lastActivityAt = collect([
                $latestSession?->completed_at,
                $latestSession?->updated_at,
                $student->reflections->max('submitted_at'),
            ])->filter()->max();

            return [
                'id' => $student->id,
                'name' => $student->name,
                'username' => $student->username,
                'class_label' => $student->class_name ?? $student->kelas ?? 'Umum',
                'mission_badges' => $missionBadges,
                'completed_missions' => $completedMissions,
                'all_completed' => $completedMissions === 4,
                'final_score' => $finalScore,
                'raw_score' => $rawScore,
                'has_reflection' => $hasReflection,
                'last_activity_at' => $lastActivityAt,
            ];
        });

        $scoredStudents = $studentRows->whereNotNull('final_score');
        $averageGrade = $scoredStudents->count() > 0
            ? round($scoredStudents->avg('final_score'), 1)
            : 0;

        if ($scoredStudents->count() === 0) {
            $gradeCategory = 'Belum Ada Nilai';
        } elseif ($averageGrade >= 85) {
            $gradeCategory = 'Sangat Baik';
        } elseif ($averageGrade >= 70) {
            $gradeCategory = 'Baik';
        } elseif ($averageGrade >= 55) {
            $gradeCategory = 'Cukup';
        } else {
            $gradeCategory = 'Perlu Bimbingan';
        }

        $tuntasCount = $studentRows->where('all_completed', true)->count();
        $completionPercent = $totalStudents > 0
            ? (int) round(($tuntasCount / $totalStudents) * 100)
            : 0;

        $submittedReflectionsCount = Reflection::count();

        $recentActivities = $studentRows
            ->sortByDesc(fn ($row) => $row['last_activity_at']?->timestamp ?? 0)
            ->take(5)
            ->values();

        $missionMeta = [
            1 => 'Misi 1 (Ukuran Set)',
            2 => 'Misi 2 (Blocking Aktor)',
            3 => 'Misi 3 (Jenis Lampu)',
            4 => 'Misi 4 (Warna Lampu)',
        ];

        $allMissionProgress = MissionProgress::all();
        $totalSessionsCount = max(1, GameSession::count());

        $missionPerformance = [];
        foreach ($missionMeta as $num => $label) {
            $completedForMission = $allMissionProgress
                ->where('mission_number', $num)
                ->where('status', 'completed')
                ->count();

            $percent = $allMissionProgress->count() > 0
                ? min(100, (int) round(($completedForMission / $totalSessionsCount) * 100))
                : 0;

            $missionPerformance[] = [
                'number' => $num,
                'label' => $label,
                'percent' => $percent,
            ];
        }

        return view('guru.dashboard', [
            'teacher' => $teacher,
            'totalStudents' => $totalStudents,
            'activeTodayCount' => $activeTodayCount,
            'averageGrade' => $averageGrade,
            'gradeCategory' => $gradeCategory,
            'tuntasCount' => $tuntasCount,
            'completionPercent' => $completionPercent,
            'submittedReflectionsCount' => $submittedReflectionsCount,
            'recentActivities' => $recentActivities,
            'missionPerformance' => $missionPerformance,
        ]);
    }
}
