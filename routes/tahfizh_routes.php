<?php

use App\Http\Controllers\MonitoringWaliController;
use App\Http\Controllers\MusyrifDashboardController;
use App\Http\Controllers\SetoranHafalanController;
use App\Http\Controllers\UjianTasmiController;
use App\Http\Middleware\EnsureWaliHasAccessToSantri;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {

    // 1. Portal Monitoring Jarak Jauh Orang Tua (Wali Santri)
    Route::prefix('wali')
        ->name('wali.')
        ->middleware([EnsureWaliHasAccessToSantri::class])
        ->group(function () {
            Route::get('/dashboard/{id_santri?}', [MonitoringWaliController::class, 'dashboard'])
                ->name('dashboard');
            Route::post('/santri/{id_santri}/kirim-pesan', [MonitoringWaliController::class, 'kirimPesanKeMusyrif'])
                ->name('kirim-pesan');
        });

    // 2. Operasional Harian Musyrif
    Route::prefix('musyrif')->name('musyrif.')->group(function () {
        Route::get('/dashboard', [MusyrifDashboardController::class, 'dashboard'])
            ->name('dashboard');
        Route::post('/absensi', [MusyrifDashboardController::class, 'simpanAbsensi'])
            ->name('absensi.store');
        Route::post('/setoran', [SetoranHafalanController::class, 'store'])
            ->name('setoran.store');
        Route::get('/santri/{id_santri}/peringatan-murajaah', [SetoranHafalanController::class, 'peringatanMurajaah'])
            ->name('peringatan-murajaah');
    });

    // 3. Tim Lajnah Penguji (Input Hasil Ujian Tasmi' / Kenaikan Juz)
    Route::prefix('penguji')->name('penguji.')->group(function () {
        Route::post('/ujian-tasmi', [UjianTasmiController::class, 'store'])
            ->name('ujian.store');
    });
});