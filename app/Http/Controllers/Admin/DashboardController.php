<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Produk;
use App\Models\ProfilPerusahaan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProduk = Produk::count();
        $produkTersedia = Produk::where('status_tersedia', true)->count();
        $totalArtikel = Artikel::count();
        $totalGaleri = Galeri::count();
        $profil = ProfilPerusahaan::first();
        $profilLengkap = $profil !== null;

        $produkTerbaru = Produk::latest()->take(5)->get();
        $artikelTerbaru = Artikel::orderByDesc('tanggal_publikasi')->latest()->take(3)->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'produkTersedia',
            'totalArtikel',
            'totalGaleri',
            'profil',
            'profilLengkap',
            'produkTerbaru',
            'artikelTerbaru'
        ));
    }
}
