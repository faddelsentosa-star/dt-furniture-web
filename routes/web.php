<?php

use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\ProfilPerusahaanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

// Public Multi-Page Company Profile Routes
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/tentang', [FrontendController::class, 'tentang'])->name('tentang');
Route::get('/produk', [FrontendController::class, 'produk'])->name('produk.index');
Route::get('/produk/{id}', [FrontendController::class, 'showProduk'])->whereNumber('id')->name('produk.show');
Route::get('/galeri', [FrontendController::class, 'galeri'])->name('galeri.index');
Route::get('/artikel', [FrontendController::class, 'artikel'])->name('artikel.index');
Route::get('/artikel/{slug}', [FrontendController::class, 'showArtikel'])->name('artikel.show');
Route::get('/kontak', [FrontendController::class, 'kontak'])->name('kontak');

// Manual Session Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Admin Routes
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Perusahaan
    Route::get('/profil', [ProfilPerusahaanController::class, 'index'])->name('profil.index');
    Route::post('/profil', [ProfilPerusahaanController::class, 'store'])->name('profil.store');
    Route::put('/profil/{profil}', [ProfilPerusahaanController::class, 'update'])->name('profil.update');
    Route::delete('/profil/{profil}', [ProfilPerusahaanController::class, 'destroy'])->name('profil.destroy');

    // Produk & Layanan Furniture (Laporan & PDF sebelum resource)
    Route::get('/produk/laporan', [ProdukController::class, 'laporan'])->name('produk.laporan');
    Route::get('/produk/pdf', [ProdukController::class, 'exportPdf'])->name('produk.pdf');
    Route::resource('produk', ProdukController::class)->except(['show']);

    // Artikel & Berita (Laporan & PDF sebelum resource)
    Route::get('/artikel/laporan', [ArtikelController::class, 'laporan'])->name('artikel.laporan');
    Route::get('/artikel/pdf', [ArtikelController::class, 'exportPdf'])->name('artikel.pdf');
    Route::resource('artikel', ArtikelController::class)->except(['show']);

    // Galeri Proyek
    Route::resource('galeri', GaleriController::class)->except(['show']);
});
