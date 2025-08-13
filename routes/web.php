
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GrafikController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\WAGatewayController;

Route::get('/wa-gateway', [WAGatewayController::class, 'index'])->name('wa-gateway.index');
Route::put('/wa-gateway', [WAGatewayController::class, 'update'])->name('wa-gateway.update');

Route::resource('siswa', \App\Http\Controllers\SiswaController::class);
Route::resource('siswa', SiswaController::class);

Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');


Route::get('/wa-gateway', [WAGatewayController::class, 'index'])->name('wa-gateway.index');


Route::get('/laporan/cetak-pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.cetakPdf');
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/pdf', [LaporanController::class, 'generatePDF'])->name('laporan.pdf');
Route::get('/laporan/cetak', [LaporanController::class, 'cetakPdf'])->name('laporan.cetak');
Route::get('/grafik', [GrafikController::class, 'index'])->name('grafik.index');

Route::get('/grafik/perhari', [App\Http\Controllers\GrafikController::class, 'perHari'])->name('grafik.perhari');

// Halaman utama → dashboard
Route::get('/', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified']);

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

// Menu Kehadiran
Route::get('/kehadiran', [KehadiranController::class, 'index'])->name('kehadiran.index');
Route::post('/kehadiran', [KehadiranController::class, 'store'])->name('kehadiran.store');

// Rekap Kehadiran
Route::get('/kehadiran/rekap', [KehadiranController::class, 'rekap'])->name('kehadiran.rekap');

// Alias: supaya route('rekap.index') tidak error
Route::get('/rekap', fn () => redirect()->route('kehadiran.rekap'))->name('rekap.index');

// Cetak Laporan PDF (opsional)

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/cetak', [LaporanController::class, 'cetakPDF'])->name('laporan.cetak');Route::get('/kehadiran/laporan-pdf', [KehadiranController::class, 'laporanPdf'])->name('laporan.pdf');
Route::get('/kehadiran', [KehadiranController::class, 'index'])->name('kehadiran.index');
Route::get('/kehadiran/create', [KehadiranController::class, 'create'])->name('kehadiran.create'); // ← ini yang belum ada
Route::post('/kehadiran', [KehadiranController::class, 'store'])->name('kehadiran.store');

// Auth & Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Login
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

require __DIR__.'/auth.php';
