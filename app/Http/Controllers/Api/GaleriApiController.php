<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GaleriApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Galeri::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $galeris = $query->latest()->get()->map(function (Galeri $item) {
            return [
                'id' => $item->id,
                'judul' => $item->judul,
                'keterangan' => $item->keterangan,
                'foto' => $item->foto,
                'foto_url' => $item->foto ? asset($item->foto) : null,
                'created_at' => $item->created_at?->toIso8601String(),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data galeri berhasil diambil.',
            'data' => $galeris,
            'total' => $galeris->count(),
        ]);
    }
}
