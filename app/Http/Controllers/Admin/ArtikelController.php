<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\ProfilPerusahaan;
use App\Support\UploadHelper;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    public function index(Request $request): View
    {
        $query = Artikel::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        $artikels = $query->orderByDesc('tanggal_publikasi')->latest()->paginate(10)->withQueryString();
        $kategoriList = Artikel::KATEGORI_LIST;

        return view('admin.artikel.index', compact('artikels', 'kategoriList'));
    }

    public function create(): View
    {
        $kategoriList = Artikel::KATEGORI_LIST;

        return view('admin.artikel.create', compact('kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateArtikel($request);
        $validated['slug'] = $this->generateUniqueSlug($validated['judul']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = UploadHelper::upload($request->file('thumbnail'), 'artikel');
        }

        Artikel::create($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dipublikasikan.');
    }

    public function edit(Artikel $artikel): View
    {
        $kategoriList = Artikel::KATEGORI_LIST;

        return view('admin.artikel.edit', compact('artikel', 'kategoriList'));
    }

    public function update(Request $request, Artikel $artikel): RedirectResponse
    {
        $validated = $this->validateArtikel($request);

        if ($validated['judul'] !== $artikel->judul) {
            $validated['slug'] = $this->generateUniqueSlug($validated['judul'], $artikel->id);
        }

        if ($request->hasFile('thumbnail')) {
            UploadHelper::delete($artikel->thumbnail);
            $validated['thumbnail'] = UploadHelper::upload($request->file('thumbnail'), 'artikel');
        }

        $artikel->update($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel): RedirectResponse
    {
        UploadHelper::delete($artikel->thumbnail);
        $artikel->delete();

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    public function laporan(): View
    {
        $artikels = Artikel::orderByDesc('tanggal_publikasi')->latest()->get();
        $profil = ProfilPerusahaan::first();
        $totalArtikel = $artikels->count();
        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB';

        return view('admin.artikel.laporan', compact(
            'artikels',
            'profil',
            'totalArtikel',
            'tanggalCetak'
        ));
    }

    public function exportPdf(Request $request): Response
    {
        $artikels = Artikel::orderByDesc('tanggal_publikasi')->latest()->get();
        $profil = ProfilPerusahaan::first();
        $logoDataUri = UploadHelper::toDataUri($profil?->logo);
        $totalArtikel = $artikels->count();
        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB';

        $pdf = Pdf::loadView('admin.artikel.pdf', compact(
            'artikels',
            'profil',
            'logoDataUri',
            'totalArtikel',
            'tanggalCetak'
        ))->setPaper('a4', 'portrait');

        $filename = 'laporan-artikel-dt-furniture.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }

    private function validateArtikel(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'string', 'max:100'],
            'konten' => ['required', 'string'],
            'tanggal_publikasi' => ['required', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'judul.required' => 'Judul artikel wajib diisi.',
            'kategori.required' => 'Kategori artikel wajib dipilih.',
            'konten.required' => 'Isi konten artikel wajib diisi.',
            'tanggal_publikasi.required' => 'Tanggal publikasi wajib diisi.',
            'tanggal_publikasi.date' => 'Format tanggal publikasi tidak valid.',
            'thumbnail.image' => 'Thumbnail harus berupa file gambar.',
            'thumbnail.mimes' => 'Format thumbnail harus jpg, jpeg, png, atau webp.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);
    }

    private function generateUniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($judul);
        if ($baseSlug === '') {
            $baseSlug = 'artikel';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Artikel::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
