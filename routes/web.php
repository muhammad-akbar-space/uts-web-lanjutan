<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MahasiswaController::class, 'home'])->name('home');
Route::get('/about', [MahasiswaController::class, 'about'])->name('about');
Route::get('/statistik-jurusan', [MahasiswaController::class, 'statistik'])->name('statistik.index');

// Route Group buat Mahasiswa
Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/', [MahasiswaController::class, 'index'])->name('index');
    Route::get('/create', [MahasiswaController::class, 'create'])->name('create');
    Route::post('/', [MahasiswaController::class, 'store'])->name('store');
    Route::get('/{id}', [MahasiswaController::class, 'show'])->name('show');
    Route::post('/{id}/nilai', [MahasiswaController::class, 'inputNilai'])->name('nilai');
});
