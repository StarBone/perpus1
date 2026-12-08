<?php

use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\RakController;
use App\Http\Controllers\Admin\PengunjungController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VisitorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VisitorController::class, 'login'])->name('visitor.login');
Route::get('/pengunjung/cari', [VisitorController::class, 'search'])->name('visitor.search');
Route::post('/pengunjung/masuk', [VisitorController::class, 'masuk'])->name('visitor.masuk');
Route::post('/pengunjung/keluar', [VisitorController::class, 'keluar'])->name('visitor.keluar');
Route::get('/perpustakaan/buku', [VisitorController::class, 'buku'])->name('visitor.buku');
Route::get('/perpustakaan/ebook', [VisitorController::class, 'ebook'])->name('visitor.ebook');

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
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('/admin/kategori', KategoriController::class)->only(['index', 'store', 'update', 'destroy'])->names('kategori');
    Route::resource('/admin/rak', RakController::class)->only(['index', 'store', 'update', 'destroy'])->names('rak');
    Route::prefix('admin/pengunjung')->name('pengunjung.')->group(function () {
        Route::get('/', [PengunjungController::class, 'index'])->name('index');
        Route::post('/siswa', [PengunjungController::class, 'storeSiswa'])->name('siswa.store');
        Route::put('/siswa/{siswa}', [PengunjungController::class, 'updateSiswa'])->name('siswa.update');
        Route::delete('/siswa/{siswa}', [PengunjungController::class, 'destroySiswa'])->name('siswa.destroy');
        Route::post('/guru', [PengunjungController::class, 'storeGuru'])->name('guru.store');
        Route::put('/guru/{guru}', [PengunjungController::class, 'updateGuru'])->name('guru.update');
        Route::delete('/guru/{guru}', [PengunjungController::class, 'destroyGuru'])->name('guru.destroy');
    });
    Route::resource('/admin/buku', BukuController::class)->only(['index', 'store', 'update', 'destroy'])->names('buku');
    Route::prefix('admin/buku/ebook')->name('buku.ebook.')->group(function () {
        Route::post('/', [BukuController::class, 'storeEbook'])->name('store');
        Route::put('/{buku}', [BukuController::class, 'updateEbook'])->name('update');
        Route::delete('/{buku}', [BukuController::class, 'destroyEbook'])->name('destroy');
    });
    Route::get('/admin/laporan', function () { return view('admin.laporan.index'); })->name('laporan');
});

require __DIR__.'/auth.php';
