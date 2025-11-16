<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthManualcontroller;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DasboardController;
use App\Http\Controllers\FBukuController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FBukuController::class, 'index'])->name('homepage');
Route::get('/katalog/{buku}', [FBukuController::class, 'detail_buku'])->name('detail_buku');
//Route::middleware(['auth'])->get('/dasboard', function () {
    //return view('welcome');
//})->name('dasboard');
Route::middleware(['auth'])->get('/dashboard', [DasboardController::class, 'index'])->name('dashboard');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::resource('kategori', KategoriController::class);
    Route::resource('penerbit', PenerbitController::class);
    Route::resource('buku', BukuController::class);
    Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'anggota']);
    Route::resource('peminjaman', PeminjamanController::class);
});

// Route login & logout
Route::get('/login', [AuthManualcontroller::class, 'index'])->name('login');
Route::post('/login', [AuthManualcontroller::class, 'loginProses'])->name('loginProses');
Route::post('/logout', [AuthManualcontroller::class, 'logout'])->name('logout');

// Route test
Route::get('/test', function () {
    return view('test');
});