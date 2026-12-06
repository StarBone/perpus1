<?php

use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\RakController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () { return view('admin.dashboard', [
        'totalbuku' => 3,
        'eksampler' => 2,
        'totalebook' => 5,
        'pengunjung' => 10
    ]); })->name('admin.dashboard');
    // Route::get('/admin/kategori', [KategoriController::class, 'index'])->name('kategori');
    Route::resource('/admin/kategori', KategoriController::class)->only(['index', 'store', 'update', 'destroy'])->names('kategori');
    Route::resource('/admin/rak', RakController::class)->only(['index', 'store', 'update', 'destroy'])->names('rak');
    Route::resource('/admin/pengunjung', PengunjungController::class)->only(['index', 'store', 'update', 'destroy'])->names('pengunjung');
    Route::get('/admin/buku', [BukuController::class, 'index'])->name('buku');
    Route::get('/admin/laporan', function () { return view('admin.buku.index'); })->name('laporan');
});

require __DIR__.'/auth.php';
