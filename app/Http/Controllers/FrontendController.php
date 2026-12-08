<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Produk;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    public function index(): View
    {
        $profil = ProfilPerusahaan::first();
        $produkUnggulan = Produk::orderByDesc('status_tersedia')->orderBy('id')->take(4)->get();
        $totalProduk = Produk::count();
        $galeriCuplikan = Galeri::orderBy('id')->take(4)->get();
        $totalGaleri = Galeri::count();
        $artikelTerbaru = Artikel::orderByDesc('tanggal_publikasi')->latest()->take(3)->get();

        return view('frontend.home', compact(
            'profil',
            'produkUnggulan',
            'totalProduk',
            'galeriCuplikan',
            'totalGaleri',
            'artikelTerbaru'
        ));
    }

    public function tentang(): View
    {
        $profil = ProfilPerusahaan::first();
        $totalProduk = Produk::count();
        $totalGaleri = Galeri::count();
        $totalArtikel = Artikel::count();

        return view('frontend.tentang', compact(
            'profil',
            'totalProduk',
            'totalGaleri',
            'totalArtikel'
        ));
    }

    public function produk(Request $request): View
    {
        $profil = ProfilPerusahaan::first();
        $kategoriList = Produk::KATEGORI_LIST;

        $query = Produk::query();

        if ($request->filled('kategori') && strtolower((string) $request->input('kategori')) !== 'all') {
            $query->where('kategori', $request->input('kategori'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->input('status') === '1') {
                $query->where('status_tersedia', true);
            } elseif ($request->input('status') === '0') {
                $query->where('status_tersedia', false);
            }
        }

        $produks = $query->latest()->get();

        return view('frontend.produk', compact(
            'profil',
            'produks',
            'kategoriList'
        ));
    }

    public function showProduk(int $id): View
    {
        $profil = ProfilPerusahaan::first();
        $produk = Produk::findOrFail($id);

        $produkTerkait = Produk::where('id', '!=', $produk->id)
            ->where('kategori', $produk->kategori)
            ->latest()
            ->take(3)
            ->get();

        if ($produkTerkait->isEmpty()) {
            $produkTerkait = Produk::where('id', '!=', $produk->id)
                ->latest()
                ->take(3)
                ->get();
        }

        $waDigits = $this->formatWaDigits($profil?->telepon);

        return view('frontend.produk-detail', compact(
            'profil',
            'produk',
            'produkTerkait',
            'waDigits'
        ));
    }

    public function galeri(Request $request): View
    {
        $profil = ProfilPerusahaan::first();
        $query = Galeri::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $galeris = $query->latest()->get();

        return view('frontend.galeri', compact('profil', 'galeris'));
    }

    public function artikel(Request $request): View
    {
        $profil = ProfilPerusahaan::first();
        $kategoriList = Artikel::KATEGORI_LIST;

        $query = Artikel::query();

        if ($request->filled('kategori') && strtolower((string) $request->input('kategori')) !== 'all') {
            $query->where('kategori', $request->input('kategori'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('konten', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $artikels = $query->orderByDesc('tanggal_publikasi')->latest()->get();

        return view('frontend.artikel', compact(
            'profil',
            'artikels',
            'kategoriList'
        ));
    }

    public function showArtikel(string $slug): View
    {
        $artikel = Artikel::where('slug', $slug)->firstOrFail();
        $profil = ProfilPerusahaan::first();
        $artikelLainnya = Artikel::where('id', '!=', $artikel->id)
            ->orderByDesc('tanggal_publikasi')
            ->take(3)
            ->get();

        return view('frontend.artikel-detail', compact(
            'artikel',
            'profil',
            'artikelLainnya'
        ));
    }

    public function kontak(): View
    {
        $profil = ProfilPerusahaan::first();
        $waDigits = $this->formatWaDigits($profil?->telepon);

        return view('frontend.kontak', compact('profil', 'waDigits'));
    }

    private function formatWaDigits(?string $telepon): string
    {
        $digits = preg_replace('/[^0-9]/', '', $telepon ?? '6281234567890');
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits ?: '6281234567890';
    }
}
