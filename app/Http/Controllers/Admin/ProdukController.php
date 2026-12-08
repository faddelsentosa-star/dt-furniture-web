<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\ProfilPerusahaan;
use App\Support\UploadHelper;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $query = Produk::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        $produks = $query->latest()->paginate(10)->withQueryString();
        $kategoriList = Produk::KATEGORI_LIST;

        return view('admin.produk.index', compact('produks', 'kategoriList'));
    }

    public function create(): View
    {
        $kategoriList = Produk::KATEGORI_LIST;

        return view('admin.produk.create', compact('kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduk($request);

        if ($request->hasFile('foto')) {
            $validated['foto'] = UploadHelper::upload($request->file('foto'), 'produk');
        }

        Produk::create($validated);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk furniture berhasil ditambahkan.');
    }

    public function edit(Produk $produk): View
    {
        $kategoriList = Produk::KATEGORI_LIST;

        return view('admin.produk.edit', compact('produk', 'kategoriList'));
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $this->validateProduk($request);

        if ($request->hasFile('foto')) {
            UploadHelper::delete($produk->foto);
            $validated['foto'] = UploadHelper::upload($request->file('foto'), 'produk');
        }

        $produk->update($validated);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        UploadHelper::delete($produk->foto);
        $produk->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function laporan(): View
    {
        $produks = Produk::orderBy('kategori')->orderBy('nama_produk')->get();
        $profil = ProfilPerusahaan::first();
        $totalProduk = $produks->count();
        $totalTersedia = $produks->where('status_tersedia', true)->count();
        $totalNilai = $produks->sum('harga');
        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB';

        return view('admin.produk.laporan', compact(
            'produks',
            'profil',
            'totalProduk',
            'totalTersedia',
            'totalNilai',
            'tanggalCetak'
        ));
    }

    public function exportPdf(Request $request): Response
    {
        $produks = Produk::orderBy('kategori')->orderBy('nama_produk')->get();
        $profil = ProfilPerusahaan::first();
        $logoDataUri = UploadHelper::toDataUri($profil?->logo);
        $totalProduk = $produks->count();
        $totalTersedia = $produks->where('status_tersedia', true)->count();
        $totalNilai = $produks->sum('harga');
        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB';

        $pdf = Pdf::loadView('admin.produk.pdf', compact(
            'produks',
            'profil',
            'logoDataUri',
            'totalProduk',
            'totalTersedia',
            'totalNilai',
            'tanggalCetak'
        ))->setPaper('a4', 'portrait');

        $filename = 'laporan-produk-dt-furniture.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }

    private function validateProduk(Request $request): array
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', Rule::in(Produk::KATEGORI_LIST)],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'string'],
            'status_tersedia' => ['required', 'boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori.required' => 'Kategori produk wajib dipilih.',
            'kategori.in' => 'Kategori produk tidak valid.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.integer' => 'Harga produk harus berupa angka bulat.',
            'harga.min' => 'Harga produk tidak boleh negatif.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
            'status_tersedia.required' => 'Status ketersediaan wajib dipilih.',
            'foto.image' => 'Foto produk harus berupa file gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto.max' => 'Ukuran foto produk maksimal 2 MB.',
        ]);

        $validated['status_tersedia'] = (bool) $validated['status_tersedia'];

        return $validated;
    }
}
