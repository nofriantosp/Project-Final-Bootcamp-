<?php

use App\Http\Controllers\AudioQuranController;
use App\Http\Controllers\QuranController;
use Illuminate\Support\Facades\Route;

Route::prefix('quran')->name('quran.')->group(function () {
    Route::get('/', [QuranController::class, 'index'])->name('index');
    Route::get('/surah/{id_surah}', [QuranController::class, 'show'])
        ->whereNumber('id_surah')
        ->name('show');

    Route::middleware('auth')->group(function () {
        Route::post('/bookmark', [QuranController::class, 'simpanBookmark'])->name('bookmark');

        // Pengelolaan MP3 Ustadz Pesantren & Syekh (Khusus Musyrif / Admin)
        Route::get('/kelola-audio', [AudioQuranController::class, 'index'])->name('audio.index');
        Route::post('/kelola-audio/qari', [AudioQuranController::class, 'storeQari'])->name('qari.store');
        Route::post('/kelola-audio/upload', [AudioQuranController::class, 'storeAudio'])->name('audio.store');
        Route::delete('/kelola-audio/{id_audio}', [AudioQuranController::class, 'destroyAudio'])->name('audio.destroy');
    });
});
