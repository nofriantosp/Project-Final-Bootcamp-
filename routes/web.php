<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MusyrifController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'wali') {
        return redirect()->route('wali.dashboard');
    }

    if ($role === 'musyrif') {
        return redirect()->route('musyrif.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/musyrif', [MusyrifController::class, 'index'])->name('musyrif.index');
    Route::get('/musyrif/tambah', [MusyrifController::class, 'create'])->name('musyrif.create');
    Route::post('/musyrif', [MusyrifController::class, 'store'])->name('musyrif.store');
    Route::get('/musyrif/{id}/edit', [MusyrifController::class, 'edit'])->name('musyrif.edit');
    Route::put('/musyrif/{id}', [MusyrifController::class, 'update'])->name('musyrif.update');
    Route::delete('/musyrif/{id}', [MusyrifController::class, 'destroy'])->name('musyrif.destroy');
});

require __DIR__.'/auth.php';

require __DIR__.'/tahfizh_routes.php';

require __DIR__.'/quran_routes.php';

require __DIR__ . '/santri_absensi_routes.php';