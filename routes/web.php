<?php
use App\Http\Controllers\Admin\AturanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\KonsultasiController;
use App\Http\Controllers\Admin\PenyakitController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KioskController;
use Illuminate\Support\Facades\Route;
// ================= KIOSK PETANI (tanpa login) =================
Route::name('kiosk.')->group(function () {
    Route::get('/', [KioskController::class, 'home'])->name('home');
    Route::get('/info', [KioskController::class, 'info'])->name('info');
    Route::post('/konsultasi/mulai', [KioskController::class, 'mulai'])->name('mulai');
    Route::get('/konsultasi', [KioskController::class, 'pertanyaan'])->name('pertanyaan');
    Route::post('/konsultasi/jawab', [KioskController::class, 'jawab'])->name('jawab');
    Route::post('/konsultasi/kembali', [KioskController::class, 'kembali'])->name('kembali');
    Route::get('/konsultasi/hasil/{konsultasi}', [KioskController::class, 'hasil'])->name('hasil');
    Route::get('/konsultasi/ulang', [KioskController::class, 'ulang'])->name('ulang');
});
// ================= LOGIN ADMINISTRATOR =================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
// ================= HALAMAN ADMINISTRATOR =================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        // CRUD basis pengetahuan (tanpa halaman show)
        Route::resource('penyakit', PenyakitController::class)->except('show');
        Route::resource('gejala', GejalaController::class)->except('show');
        Route::resource('aturan', AturanController::class)->except('show');
        // Riwayat konsultasi petani
        Route::resource('konsultasi', KonsultasiController::class)->only([
            'index',
            'show',
            'destroy'
        ]);
    });