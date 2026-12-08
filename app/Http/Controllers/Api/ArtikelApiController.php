<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtikelApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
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

        $artikels = $query->orderByDesc('tanggal_publikasi')
            ->latest()
            ->get()
            ->map(fn (Artikel $item) => $this->transformArtikel($item));

        return response()->json([
            'success' => true,
            'message' => 'Data artikel berhasil diambil.',
            'data' => $artikels,
            'total' => $artikels->count(),
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $artikel = Artikel::where('slug', $slug)->first();

        if (! $artikel) {
            return response()->json([
                'success' => false,
                'message' => 'Artikel tidak ditemukan.',
                'data' => null,
                'total' => 0,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail artikel berhasil diambil.',
            'data' => $this->transformArtikel($artikel),
            'total' => 1,
        ]);
    }

    private function transformArtikel(Artikel $artikel): array
    {
        return [
            'id' => $artikel->id,
            'judul' => $artikel->judul,
            'slug' => $artikel->slug,
            'kategori' => $artikel->kategori,
            'konten' => $artikel->konten,
            'ringkasan' => Str::limit(strip_tags($artikel->konten), 120),
            'tanggal_publikasi' => $artikel->tanggal_publikasi?->format('Y-m-d'),
            'tanggal_format' => $artikel->tanggal_publikasi?->translatedFormat('d M Y'),
            'thumbnail' => $artikel->thumbnail,
            'thumbnail_url' => $artikel->thumbnail ? asset($artikel->thumbnail) : null,
            'detail_url' => route('artikel.show', $artikel->slug),
            'created_at' => $artikel->created_at?->toIso8601String(),
        ];
    }
}
