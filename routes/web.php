<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

if (config('database.default') === 'sqlite') {
    $dbPath = config('database.connections.sqlite.database');
    if ($dbPath && !file_exists($dbPath)) {
        touch($dbPath);
    }
    if (!Schema::hasTable('users')) {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nis')->nullable()->unique();
            $table->string('kelas')->nullable();
            $table->enum('role', ['siswa', 'guru'])->default('siswa');
            $table->boolean('siap_pkl')->default(false);
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
        User::create([
            'name' => 'Admin Guru RPL',
            'role' => 'guru',
            'email' => 'guru@smktelkom.sch.id',
            'password' => Hash::make('password'),
        ]);
    }
    if (!Schema::hasTable('projects')) {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('judul');
            $table->string('kategori');
            $table->string('tech_stack');
            $table->text('deskripsi');
            $table->longText('gambar');
            $table->string('link_github')->nullable();
            $table->string('link_demo')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->text('catatan_guru')->nullable();
            $table->timestamps();
        });
    }
}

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
