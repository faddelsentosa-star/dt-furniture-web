<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProdukApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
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

        if ($request->has('status') && $request->input('status') !== '' && $request->input('status') !== null) {
            $statusParam = strtolower((string) $request->input('status'));
            if (in_array($statusParam, ['1', 'true', 'tersedia'], true)) {
                $query->where('status_tersedia', true);
            } elseif (in_array($statusParam, ['0', 'false', 'habis', 'pre-order'], true)) {
                $query->where('status_tersedia', false);
            }
        }

        $produks = $query->latest()->get()->map(fn (Produk $item) => $this->transformProduk($item));

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil diambil.',
            'data' => $produks,
            'total' => $produks->count(),
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $produk = ctype_digit($id) ? Produk::find((int) $id) : null;

        if (! $produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data' => null,
                'total' => 0,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil.',
            'data' => $this->transformProduk($produk),
            'total' => 1,
        ]);
    }

    private function transformProduk(Produk $produk): array
    {
        return [
            'id' => $produk->id,
            'nama_produk' => $produk->nama_produk,
            'kategori' => $produk->kategori,
            'harga' => $produk->harga,
            'harga_format' => $produk->harga_format,
            'deskripsi' => $produk->deskripsi,
            'status_tersedia' => $produk->status_tersedia,
            'status_label' => $produk->status_tersedia ? 'Tersedia' : 'Pre-Order',
            'foto' => $produk->foto,
            'foto_url' => $produk->foto ? asset($produk->foto) : null,
            'detail_url' => route('produk.show', $produk->id),
            'created_at' => $produk->created_at?->toIso8601String(),
            'updated_at' => $produk->updated_at?->toIso8601String(),
        ];
    }
}
