<?php

use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\Auth\TeacherAuthController;
use App\Http\Controllers\Guru\GameResultController;
use App\Http\Controllers\Guru\QuestionManagementController;
use App\Http\Controllers\Guru\StudentManagementController;
use App\Http\Controllers\Guru\TeacherDashboardController;
use App\Http\Controllers\Siswa\MissionController;
use App\Http\Controllers\Siswa\StudentDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('siswa.login');
});

Route::prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/login', [StudentAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [StudentAuthController::class, 'login'])->name('login.submit');

    // Route Register / Daftar Akun Siswa
    Route::get('/register', [StudentAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [StudentAuthController::class, 'register'])->name('register.submit');

    Route::middleware(['auth', 'role:siswa'])->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::post('/mulai-permainan', [StudentDashboardController::class, 'startGame'])->name('game.start');

        // Misi 1: Ukuran Set Panggung
        Route::get('/misi-1', [MissionController::class, 'showMisi1'])->name('misi1');
        Route::post('/misi-1', [MissionController::class, 'submitMisi1'])->name('misi1.submit');

        // Misi 2: Posisi Aktor (Blocking)
        Route::get('/misi-2', [MissionController::class, 'showMisi2'])->name('misi2');
        Route::post('/misi-2', [MissionController::class, 'submitMisi2'])->name('misi2.submit');

        // Misi 3: Jenis & Arah Lampu Panggung
        Route::get('/misi-3', [MissionController::class, 'showMisi3'])->name('misi3');
        Route::post('/misi-3', [MissionController::class, 'submitMisi3'])->name('misi3.submit');

        // Misi 4: Warna Lampu & Suasana Adegan
        Route::get('/misi-4', [MissionController::class, 'showMisi4'])->name('misi4');
        Route::post('/misi-4', [MissionController::class, 'submitMisi4'])->name('misi4.submit');

        // Visual Panggung Akhir & Refleksi Pembelajaran
        Route::get('/hasil-akhir', [MissionController::class, 'showHasilAkhir'])->name('hasil');
        Route::get('/refleksi', [MissionController::class, 'showRefleksi'])->name('refleksi');
        Route::post('/refleksi', [MissionController::class, 'submitRefleksi'])->name('refleksi.submit');

        Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');
    });
});

Route::prefix('guru')->name('guru.')->group(function () {
    Route::get('/login', [TeacherAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [TeacherAuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'role:guru'])->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

        // Kelola Data Siswa (CRUD)
        Route::get('/data-siswa', [StudentManagementController::class, 'index'])->name('siswa.index');
        Route::post('/data-siswa', [StudentManagementController::class, 'store'])->name('siswa.store');
        Route::put('/data-siswa/{siswa}', [StudentManagementController::class, 'update'])->name('siswa.update');
        Route::delete('/data-siswa/{siswa}', [StudentManagementController::class, 'destroy'])->name('siswa.destroy');

        // Kelola Brief Skenario Misi 1–4
        Route::get('/kelola-soal', [QuestionManagementController::class, 'index'])->name('soal.index');
        Route::put('/kelola-soal/{soal}', [QuestionManagementController::class, 'update'])->name('soal.update');

        // Tinjauan Visual Karya Panggung & Penilaian Guru
        Route::get('/hasil-permainan', [GameResultController::class, 'hasilIndex'])->name('hasil.index');
        Route::post('/hasil-permainan/{session}/nilai', [GameResultController::class, 'gradeSession'])->name('hasil.grade');

        // Jawaban Refleksi Siswa
        Route::get('/jawaban-refleksi', [GameResultController::class, 'refleksiIndex'])->name('refleksi.index');

        Route::post('/logout', [TeacherAuthController::class, 'logout'])->name('logout');
    });
});
