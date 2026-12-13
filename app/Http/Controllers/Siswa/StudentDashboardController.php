<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use App\Models\MissionProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    /**
     * Menampilkan halaman Dashboard Siswa dengan data nyata milik user yang sedang login.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Ambil seluruh riwayat sesi milik siswa ini saja (urut dari sesi 1 ke terbaru)
        $allSessions = GameSession::where('user_id', $user->id)
            ->orderBy('session_number')
            ->get();

        // Ambil 7 sesi terakhir untuk ditampilkan di grafik batang
        $recentSessions = $allSessions->take(-7)->values();

        // Ambil sesi aktif (in_progress) jika ada, jika tidak ambil sesi terakhir siswa
        $currentSession = GameSession::where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->latest('session_number')
            ->first()
            ?? $allSessions->last();

        // Definisi 4 misi standar Theater Director
        $missionDefinitions = [
            1 => ['title' => 'MISI 1: Ukuran Set', 'icon' => 'dimension'],
            2 => ['title' => 'MISI 2: Blocking Aktor', 'icon' => 'blocking'],
            3 => ['title' => 'MISI 3: Jenis Lampu', 'icon' => 'light_type'],
            4 => ['title' => 'MISI 4: Warna Lampu', 'icon' => 'light_color'],
        ];

        // Ambil progres misi dari sesi saat ini (hanya milik user ini)
        $progressMap = collect();
        if ($currentSession) {
            $progressMap = MissionProgress::where('game_session_id', $currentSession->id)
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('mission_number');
        }

        // Susun array 4 misi lengkap dengan status dari database
        $missions = [];
        $completedCount = 0;

        foreach ($missionDefinitions as $number => $meta) {
            $record = $progressMap->get($number);

            if ($record) {
                $status = $record->status; // completed | in_progress | locked
            } else {
                // Jika siswa belum punya sesi sama sekali, Misi 1 siap dimulai, Misi 2-4 terkunci
                $status = ($number === 1) ? 'in_progress' : 'locked';
            }

            if ($status === 'completed') {
                $completedCount++;
            }

            $missions[] = [
                'number' => $number,
                'title' => $meta['title'],
                'icon' => $meta['icon'],
                'status' => $status,
                'score' => $record->score ?? 0,
            ];
        }

        // Skor & akurasi terbaru dari database (0 jika siswa belum pernah bermain)
        $latestScore = $currentSession?->total_score ?? 0;
        $latestAccuracy = $currentSession?->accuracy_percentage ?? 0;
        $maxChartScore = max(1000, $recentSessions->max('total_score') ?? 1000);

        return view('siswa.dashboard', [
            'user' => $user,
            'missions' => $missions,
            'completedCount' => $completedCount,
            'totalMissions' => 4,
            'latestScore' => $latestScore,
            'latestAccuracy' => $latestAccuracy,
            'recentSessions' => $recentSessions,
            'maxChartScore' => $maxChartScore,
            'currentSession' => $currentSession,
        ]);
    }

    /**
     * Memulai permainan baru atau memulai ulang sesi dari Misi 1 (tanpa menghapus riwayat sesi lama).
     */
    public function startGame(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $forceRestart = $request->boolean('restart');

        // Jika siswa menekan "Mulai Ulang Permainan", tandai sesi in_progress lama sebagai abandoned
        if ($forceRestart) {
            GameSession::where('user_id', $user->id)
                ->where('status', 'in_progress')
                ->update(['status' => 'abandoned']);
        }

        // Cek apakah sudah ada sesi yang sedang berjalan milik siswa ini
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

        // Arahkan langsung ke halaman Misi 1
        return redirect()->route('siswa.misi1');
    }
}
