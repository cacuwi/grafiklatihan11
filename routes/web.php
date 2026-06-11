<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GrafikMahasiswaController;

Route::get('/praktikum-eda', [GrafikMahasiswaController::class, 'index']);
// Jika ingin halaman utama otomatis mengarah ke sini juga:
Route::get('/', [GrafikMahasiswaController::class, 'index']);