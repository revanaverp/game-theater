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

        $activeTodayStudents = $students->filter(function ($student) {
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

            $missionStatuses = [];
            $completedMissions = 0;

            for ($m = 1; $m <= 4; $m++) {
                $mp = $progressByMission->get($m);
                $status = $mp?->status ?? 'locked';
                if ($status === 'completed') {
                    $completedMissions++;
                }
                $missionStatuses[$m] = $status;
            }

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
                'class_label' => $student->kelas ?: 'Umum',
                'mission_statuses' => $missionStatuses,
                'completed_missions' => $completedMissions,
                'all_completed' => $completedMissions === 4,
                'teacher_score' => $latestSession?->teacher_score,
                'has_reflection' => $hasReflection,
                'last_activity_at' => $lastActivityAt,
            ];
        });

        $gradedScores = $studentRows->pluck('teacher_score')->filter(fn ($v) => !is_null($v));
        $gradedCount = $gradedScores->count();
        $averageClassGrade = $gradedCount > 0 ? round($gradedScores->avg(), 1) : null;

        if ($averageClassGrade === null) {
            $gradeCategory = 'Menunggu Penilaian Guru';
        } elseif ($averageClassGrade >= 85) {
            $gradeCategory = 'Kategori: Sangat Baik';
        } elseif ($averageClassGrade >= 70) {
            $gradeCategory = 'Kategori: Baik';
        } else {
            $gradeCategory = 'Kategori: Perlu Bimbingan';
        }

        $tuntasCount = $studentRows->where('all_completed', true)->count();
        $completionPercentage = $totalStudents > 0
            ? (int) round(($tuntasCount / $totalStudents) * 100)
            : 0;

        $totalReflectionsSubmitted = Reflection::whereHas('user', fn ($q) => $q->where('role', 'siswa'))->count();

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

        $totalSessionsCount = max(1, GameSession::whereHas('user', fn ($q) => $q->where('role', 'siswa'))->count());

        $missionPerformance = [];
        foreach ($missionMeta as $num => $label) {
            $completedForMission = MissionProgress::where('mission_number', $num)
                ->where('status', 'completed')
                ->whereHas('user', fn ($q) => $q->where('role', 'siswa'))
                ->count();

            $percent = $totalStudents > 0
                ? min(100, (int) round(($completedForMission / $totalSessionsCount) * 100))
                : 0;

            $missionPerformance[] = [
                'number' => $num,
                'label' => $label,
                'percent' => $percent,
                'percentage' => $percent,
            ];
        }

        return view('guru.dashboard', [
            'teacher' => $teacher,
            'totalStudents' => $totalStudents,
            'activeTodayStudents' => $activeTodayStudents,
            'averageClassGrade' => $averageClassGrade,
            'gradedCount' => $gradedCount,
            'gradeCategory' => $gradeCategory,
            'tuntasCount' => $tuntasCount,
            'completionPercentage' => $completionPercentage,
            'totalReflectionsSubmitted' => $totalReflectionsSubmitted,
            'recentActivities' => $recentActivities,
            'missionPerformance' => $missionPerformance,
        ]);
    }
}
