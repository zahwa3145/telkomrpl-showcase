<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Bisa diakses siapa saja tanpa login)
Route::get('/', [ProjectController::class, 'index'])->name('home');
Route::get('/project/{project}', [ProjectController::class, 'show'])->name('project.show');

// Autentikasi (Login & Register NIS Siswa)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Khusus Pengguna yang Sudah Login (Siswa & Guru)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ProjectController::class, 'dashboard'])->name('dashboard');
    Route::post('/project', [ProjectController::class, 'store'])->name('project.store');
    Route::delete('/project/{project}', [ProjectController::class, 'destroy'])->name('project.destroy');
    Route::post('/toggle-pkl', [AuthController::class, 'togglePkl'])->name('toggle.pkl');
    
    // Khusus Guru: Tandai Karya Terbaik, Simpan Feedback Guru, & Tambah Akun Guru Baru
    Route::post('/project/{project}/feature', [ProjectController::class, 'toggleFeature'])->name('project.feature');
    Route::post('/project/{project}/feedback', [ProjectController::class, 'saveFeedback'])->name('project.feedback');
    Route::post('/guru/tambah', [AuthController::class, 'storeGuru'])->name('guru.store');
});
