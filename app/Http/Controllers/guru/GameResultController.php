<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use App\Models\Reflection;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GameResultController extends Controller
{
    public function hasilIndex(Request $request): View
    {
        $kelas = trim((string) $request->query('kelas', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $availableClasses = User::where('role', 'siswa')
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $query = GameSession::with([
            'user:id,name,username,kelas',
            'missionProgresses',
            'reflection',
        ])->whereHas('user', fn ($q) => $q->where('role', 'siswa'));

        if ($kelas !== '') {
            $query->whereHas('user', fn ($q) => $q->where('kelas', $kelas));
        }

        if ($statusFilter === 'graded') {
            $query->whereNotNull('teacher_score');
        } elseif ($statusFilter === 'all') {
            // Tampilkan semua status karya
        } elseif ($statusFilter === 'completed') {
            $query->where('status', 'completed');
        } elseif ($statusFilter === 'in_progress') {
            $query->where('status', 'in_progress');
        } else {
            // Default & 'ungraded': hanya tampilkan karya yang belum dinilai guru
            $statusFilter = 'ungraded';
            $query->whereNull('teacher_score');
        }

        $sessions = $query->orderByDesc('updated_at')->paginate(12)->withQueryString();

        $completedBase = GameSession::where('status', 'completed')
            ->whereHas('user', fn ($q) => $q->where('role', 'siswa'));

        $totalCompletedSessions = (clone $completedBase)->count();
        $totalGradedSessions = (clone $completedBase)->whereNotNull('teacher_score')->count();
        $totalPendingGrade = (clone $completedBase)->whereNull('teacher_score')->count();
        $averageTeacherScore = $totalGradedSessions > 0
            ? (int) round((clone $completedBase)->whereNotNull('teacher_score')->avg('teacher_score'))
            : null;

        return view('guru.hasil.index', [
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

    public function gradeSession(Request $request, GameSession $session): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_score' => ['required', 'integer', 'min:0', 'max:100'],
            'teacher_feedback' => ['nullable', 'string', 'max:1000'],
        ], [
            'teacher_score.required' => 'Nilai karya panggung wajib diisi (0–100).',
            'teacher_score.integer' => 'Nilai harus berupa angka bulat.',
            'teacher_score.min' => 'Nilai minimal adalah 0.',
            'teacher_score.max' => 'Nilai maksimal adalah 100.',
        ]);

        $session->update([
            'teacher_score' => (int) $validated['teacher_score'],
            'teacher_feedback' => $validated['teacher_feedback'] ? trim($validated['teacher_feedback']) : null,
            'graded_at' => now(),
            'graded_by' => Auth::id(),
        ]);

        return redirect()
            ->route('guru.hasil.index', array_filter([
                'kelas' => $request->query('kelas'),
                'status' => $request->query('status'),
            ]))
            ->with('status', "Nilai karya {$session->user?->name} (Rancangan #{$session->session_number}) berhasil disimpan: {$validated['teacher_score']}/100.");
    }

    public function refleksiIndex(Request $request): View
    {
        $kelas = trim((string) $request->query('kelas', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $availableClasses = User::where('role', 'siswa')
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $studentsQuery = User::where('role', 'siswa')
            ->with([
                'reflections' => fn ($q) => $q->latest('submitted_at'),
                'gameSessions' => fn ($q) => $q->with('missionProgresses')->latest('session_number'),
            ])
            ->orderBy('kelas')
            ->orderBy('name');

        if ($kelas !== '') {
            $studentsQuery->where('kelas', $kelas);
        }

        if ($statusFilter === 'submitted') {
            $studentsQuery->whereHas('reflections');
        } elseif ($statusFilter === 'pending') {
            $studentsQuery->whereDoesntHave('reflections');
        }

        $students = $studentsQuery->paginate(10)->withQueryString();

        $totalSiswa = User::where('role', 'siswa')->count();
        $submittedStudentsCount = User::where('role', 'siswa')->whereHas('reflections')->count();
        $pendingStudentsCount = max(0, $totalSiswa - $submittedStudentsCount);
        $totalReflectionsCount = Reflection::whereHas('user', fn ($q) => $q->where('role', 'siswa'))->count();

        return view('guru.refleksi.index', [
            'students' => $students,
            'availableClasses' => $availableClasses,
            'kelas' => $kelas,
            'statusFilter' => $statusFilter,
            'totalSiswa' => $totalSiswa,
            'submittedStudentsCount' => $submittedStudentsCount,
            'pendingStudentsCount' => $pendingStudentsCount,
            'totalReflectionsCount' => $totalReflectionsCount,
        ]);
    }
}
