<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MahasiswaController::class, 'home'])->name('home');
Route::get('/about', [MahasiswaController::class, 'about'])->name('about');
Route::get('/statistik', [\App\Http\Controllers\StatistikController::class, 'statistik'])->name('statistik.index');

// Route Mahasiswa
Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/', [MahasiswaController::class, 'index'])->name('index');
    Route::get('/create', [MahasiswaController::class, 'create'])->name('create');
    Route::post('/', [MahasiswaController::class, 'store'])->name('store');
    Route::get('/{id}', [MahasiswaController::class, 'show'])->name('show');
    Route::post('/{id}/nilai', [\App\Http\Controllers\NilaiController::class, 'inputNilai'])->name('nilai');
});
