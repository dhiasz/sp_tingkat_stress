<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KonsultasiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [KonsultasiController::class, 'index'])
    ->name('konsultasi.index');

Route::post('/konsultasi/proses', [KonsultasiController::class, 'proses'])
    ->name('konsultasi.proses');
