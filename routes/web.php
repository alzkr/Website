<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LokasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [ArticleController::class, 'index'])->name('berita.index');
Route::get('/berita/{article}', [ArticleController::class, 'show'])->name('berita.show');

Route::get('/buletin', [BulletinController::class, 'index'])->name('buletin.index');
Route::get('/buletin/{bulletin}', [BulletinController::class, 'show'])->name('buletin.show');
Route::get('/buletin/{bulletin}/unduh', [BulletinController::class, 'unduh'])->name('buletin.unduh');

Route::view('/tentang-kami', 'tentang')->name('tentang');

Route::get('/lokasi/terdekat', [LokasiController::class, 'terdekat'])
    ->middleware('throttle:30,1')
    ->name('lokasi.terdekat');
