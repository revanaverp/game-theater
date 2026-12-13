<?php

use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\Auth\TeacherAuthController;
use App\Http\Controllers\Guru\GameResultController;
use App\Http\Controllers\Guru\QuestionManagementController;
use App\Http\Controllers\Guru\ReflectionReviewController;
use App\Http\Controllers\Guru\StudentManagementController;
use App\Http\Controllers\Guru\TeacherDashboardController;
use App\Http\Controllers\Siswa\MissionController;
use App\Http\Controllers\Siswa\StudentDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('siswa.login');
});

// ==================== ROUTE SISWA ====================
Route::prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/login', [StudentAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [StudentAuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'role:siswa'])->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::post('/mulai-permainan', [StudentDashboardController::class, 'startGame'])->name('game.start');

        // Misi 1: Menentukan Ukuran Panggung
        Route::get('/misi-1', [MissionController::class, 'showMisi1'])->name('misi1');
        Route::post('/misi-1', [MissionController::class, 'submitMisi1'])->name('misi1.submit');

        // Misi 2: Menentukan Posisi Aktor (Blocking)
        Route::get('/misi-2', [MissionController::class, 'showMisi2'])->name('misi2');
        Route::post('/misi-2', [MissionController::class, 'submitMisi2'])->name('misi2.submit');

        // Misi 3: Memilih Jenis Lampu Panggung
        Route::get('/misi-3', [MissionController::class, 'showMisi3'])->name('misi3');
        Route::post('/misi-3', [MissionController::class, 'submitMisi3'])->name('misi3.submit');

        // Misi 4: Menentukan Warna Lampu Panggung
        Route::get('/misi-4', [MissionController::class, 'showMisi4'])->name('misi4');
        Route::post('/misi-4', [MissionController::class, 'submitMisi4'])->name('misi4.submit');

        // Halaman Hasil Akhir Permainan
        Route::get('/hasil-akhir', [MissionController::class, 'showHasilAkhir'])->name('hasil');

        // Halaman Refleksi Pembelajaran
        Route::get('/refleksi', [MissionController::class, 'showRefleksi'])->name('refleksi');
        Route::post('/refleksi', [MissionController::class, 'submitRefleksi'])->name('refleksi.submit');

        Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');
    });
});

// ==================== ROUTE GURU ====================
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

        // Kelola Soal & Kunci Jawaban Misi 1–4
        Route::get('/kelola-soal', [QuestionManagementController::class, 'index'])->name('soal.index');
        Route::put('/kelola-soal/{soal}', [QuestionManagementController::class, 'update'])->name('soal.update');

        // Hasil Permainan Siswa
        Route::get('/hasil-permainan', [GameResultController::class, 'index'])->name('hasil.index');

        // Jawaban Refleksi Siswa
        Route::get('/jawaban-refleksi', [ReflectionReviewController::class, 'index'])->name('refleksi.index');

        Route::post('/logout', [TeacherAuthController::class, 'logout'])->name('logout');
    });
});
