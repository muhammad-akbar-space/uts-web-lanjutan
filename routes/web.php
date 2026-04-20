<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AkademikController;

Route::get('/', [AkademikController::class, 'index']);
Route::get('/about', [AkademikController::class, 'about']);
Route::get('/profile', [AkademikController::class, 'profile']);
