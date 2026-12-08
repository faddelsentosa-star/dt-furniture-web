<?php

use App\Http\Controllers\Api\ArtikelApiController;
use App\Http\Controllers\Api\GaleriApiController;
use App\Http\Controllers\Api\ProdukApiController;
use App\Http\Controllers\Api\ProfilApiController;
use Illuminate\Support\Facades\Route;

Route::get('/profil', [ProfilApiController::class, 'index'])->name('api.profil.index');
Route::get('/produk', [ProdukApiController::class, 'index'])->name('api.produk.index');
Route::get('/produk/{id}', [ProdukApiController::class, 'show'])->name('api.produk.show');
Route::get('/artikel', [ArtikelApiController::class, 'index'])->name('api.artikel.index');
Route::get('/artikel/{slug}', [ArtikelApiController::class, 'show'])->name('api.artikel.show');
Route::get('/galeri', [GaleriApiController::class, 'index'])->name('api.galeri.index');
