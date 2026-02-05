<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Profile
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');
    
    // Programs
    Route::resource('programs', ProgramController::class);
    Route::post('/programs/{program}/upload-video', [ProgramController::class, 'uploadVideo'])->name('programs.upload-video');
    Route::post('/programs/{program}/upload-dokumen', [ProgramController::class, 'uploadDokumen'])->name('programs.upload-dokumen');
    
    // Berita
    Route::resource('berita', BeritaController::class)->parameters([
    'berita' => 'berita' // Memaksa parameter menjadi {berita} bukan {beritum}
]);
    Route::post('/berita/{berita}/upload-video', [BeritaController::class, 'uploadVideo'])->name('berita.upload-video');
    Route::post('/berita/{berita}/upload-dokumen', [BeritaController::class, 'uploadDokumen'])->name('berita.upload-dokumen');
    
    // Videos
    Route::resource('videos', VideoController::class);
    Route::get('/videos/{video}/download', [VideoController::class, 'download'])->name('videos.download');
    Route::get('/videos/{video}/stream', [VideoController::class, 'stream'])->name('videos.stream');
    
    // Dokumen
    Route::resource('dokumen', DokumenController::class);
    Route::get('/dokumen/{dokumen}/download', [DokumenController::class, 'download'])->name('dokumen.download');
    Route::get('/dokumen/{dokumen}/preview', [DokumenController::class, 'preview'])->name('dokumen.preview');
    
    // Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/program', [LaporanController::class, 'program'])->name('program');
        Route::get('/berita', [LaporanController::class, 'berita'])->name('berita');
        Route::get('/statistik', [LaporanController::class, 'statistik'])->name('statistik');
    });
    
    // Admin Only Routes
    Route::middleware('role:Admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});
