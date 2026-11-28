<?php

use App\Http\Controllers\AbsensiSantriController;
use App\Http\Controllers\SantriController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Manajemen Anggota Santri & Halaqah
    Route::prefix('santri')->name('santri.')->group(function () {
        Route::get('/', [SantriController::class, 'index'])->name('index');
        Route::get('/tambah', [SantriController::class, 'create'])->name('create');
        Route::post('/', [SantriController::class, 'store'])->name('store');
        Route::get('/{id_santri}/edit', [SantriController::class, 'edit'])->whereNumber('id_santri')->name('edit');
        Route::put('/{id_santri}', [SantriController::class, 'update'])->whereNumber('id_santri')->name('update');
        Route::delete('/{id_santri}', [SantriController::class, 'destroy'])->whereNumber('id_santri')->name('destroy');
    });

    Route::post('/halaqah', [SantriController::class, 'storeHalaqah'])->name('halaqah.store');

    // Pencatatan & Rekapitulasi Absensi Halaqah Santri
    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [AbsensiSantriController::class, 'index'])->name('index');
        Route::post('/', [AbsensiSantriController::class, 'store'])->name('store');
        Route::get('/rekap', [AbsensiSantriController::class, 'rekap'])->name('rekap');
        Route::get('/rekap/export-csv', [AbsensiSantriController::class, 'exportCsv'])->name('export');
    });
});
