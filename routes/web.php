<?php

use App\Http\Controllers\ProfilController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('auth')->group(function () {

    // Dashboard - bisa diakses semua role yang sudah login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil - bisa diakses semua role
    Route::get('/profile', [ProfilController::class, 'index'])->name('profile.edit');
    Route::patch('/profile', [ProfilController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/profile/password', [ProfilController::class, 'updatePassword'])->name('profile.update-password');

    // Input Presensi - HANYA guru_bk
    Route::middleware('role:guru_bk')->group(function () {
        Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');
        Route::post('/presensi', [PresensiController::class, 'store'])->name('presensi.store');
    });

    // Laporan Rekap - bisa diakses semua role
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'downloadPdf'])->name('laporan.pdf');

    // HANYA bisa diakses role admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('kelola-user', UserController::class);
        Route::patch('kelola-user/{kelolaUser}/reset-password', [UserController::class, 'resetPassword'])
        ->name('kelola-user.reset-password');
        Route::resource('data-kelas', KelasController::class);
        Route::get('data-siswa-naik-kelas', [SiswaController::class, 'naikKelasForm'])->name('data-siswa.naik-kelas');
        Route::post('data-siswa-naik-kelas', [SiswaController::class, 'prosesNaikKelas'])->name('data-siswa.proses-naik-kelas');
        Route::post('data-siswa-ganti-semester', [SiswaController::class, 'gantiSemester'])->name('data-siswa.ganti-semester');
        Route::resource('data-siswa', SiswaController::class);
        Route::delete('data-siswa-hapus-semua', [SiswaController::class, 'destroyAll'])->name('data-siswa.destroy-all');
        Route::get('data-siswa-import', [SiswaController::class, 'importForm'])->name('data-siswa.import-form');
        Route::post('data-siswa-import', [SiswaController::class, 'import'])->name('data-siswa.import');
    });

});

require __DIR__.'/auth.php';