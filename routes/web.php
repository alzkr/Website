<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LokasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lokasi/terdekat', [LokasiController::class, 'terdekat'])
    ->middleware('throttle:30,1')
    ->name('lokasi.terdekat');
