<?php
use App\Http\Controllers\Admin\AturanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\PenyakitController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
// Halaman uji tampilan (Pertemuan 9)
Route::get('/', function () {
    return view('uji');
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
    });