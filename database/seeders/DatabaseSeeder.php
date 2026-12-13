<?php

namespace Database\Seeders;

use App\Models\GameSession;
use App\Models\MissionProgress;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Siswa 01 (memiliki progres & riwayat sesi)
        $siswa1 = User::updateOrCreate(
            ['username' => 'siswa01'],
            [
                'name' => 'Budi Santoso',
                'email' => 'siswa01@theater.test',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Akun Siswa 02 (siswa baru tanpa progres - untuk uji isolasi data antar siswa)
        User::updateOrCreate(
            ['username' => 'siswa02'],
            [
                'name' => 'Siti Aminah',
                'email' => 'siswa02@theater.test',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
            ]
        );

        // 3. Akun Guru Awal (Ketentuan Login Guru: guru123 / guru12345)
        User::updateOrCreate(
            ['username' => 'guru123'],
            [
                'name' => 'Guru Pembimbing Teater',
                'email' => 'guru123@theater.test',
                'role' => 'guru',
                'password' => Hash::make('guru12345'),
            ]
        );

        // 4. Akun Guru Cadangan (jika sebelumnya pernah dipakai)
        User::updateOrCreate(
            ['username' => 'guru01'],
            [
                'name' => 'Ibu Sari',
                'email' => 'guru01@theater.test',
                'role' => 'guru',
                'password' => Hash::make('password123'),
            ]
        );

        // Hapus sesi lama siswa01 jika seeding dijalankan ulang
        $siswa1->gameSessions()->delete();

        // Buat riwayat 6 sesi selesai sebelumnya untuk grafik Sesi 1 - Sesi 6
        $history = [
            ['session_number' => 1, 'score' => 680, 'accuracy' => 76],
            ['session_number' => 2, 'score' => 720, 'accuracy' => 80],
            ['session_number' => 3, 'score' => 750, 'accuracy' => 84],
            ['session_number' => 4, 'score' => 790, 'accuracy' => 86],
            ['session_number' => 5, 'score' => 810, 'accuracy' => 89],
            ['session_number' => 6, 'score' => 830, 'accuracy' => 90],
        ];

        foreach ($history as $item) {
            GameSession::create([
                'user_id' => $siswa1->id,
                'session_number' => $item['session_number'],
                'total_score' => $item['score'],
                'accuracy_percentage' => $item['accuracy'],
                'status' => 'completed',
                'completed_at' => now()->subDays(7 - $item['session_number']),
            ]);
        }

        // Buat Sesi ke-7 (sedang berjalan: Misi 1 & 2 selesai, Misi 3 berjalan, Misi 4 terkunci)
        $activeSession = GameSession::create([
            'user_id' => $siswa1->id,
            'session_number' => 7,
            'total_score' => 850,
            'accuracy_percentage' => 92,
            'status' => 'in_progress',
        ]);

        $missions = [
            ['mission_number' => 1, 'status' => 'completed', 'score' => 420, 'accuracy' => 94, 'completed_at' => now()->subHours(2)],
            ['mission_number' => 2, 'status' => 'completed', 'score' => 430, 'accuracy' => 90, 'completed_at' => now()->subHour()],
            ['mission_number' => 3, 'status' => 'in_progress', 'score' => 0, 'accuracy' => 0, 'completed_at' => null],
            ['mission_number' => 4, 'status' => 'locked', 'score' => 0, 'accuracy' => 0, 'completed_at' => null],
        ];

        foreach ($missions as $m) {
            MissionProgress::create([
                'game_session_id' => $activeSession->id,
                'user_id' => $siswa1->id,
                'mission_number' => $m['mission_number'],
                'status' => $m['status'],
                'score' => $m['score'],
                'accuracy' => $m['accuracy'],
                'completed_at' => $m['completed_at'],
            ]);
        }
    }
}
