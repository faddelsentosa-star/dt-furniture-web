<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\JsonResponse;

class ProfilApiController extends Controller
{
    public function index(): JsonResponse
    {
        $profil = ProfilPerusahaan::first();

        if (! $profil) {
            return response()->json([
                'success' => false,
                'message' => 'Data profil perusahaan belum tersedia.',
                'data' => null,
                'total' => 0,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data profil perusahaan berhasil diambil.',
            'data' => [
                'id' => $profil->id,
                'nama_perusahaan' => $profil->nama_perusahaan,
                'tagline' => $profil->tagline,
                'tentang_kami' => $profil->tentang_kami,
                'visi' => $profil->visi,
                'misi' => $profil->misi,
                'alamat' => $profil->alamat,
                'telepon' => $profil->telepon,
                'email' => $profil->email,
                'logo' => $profil->logo,
                'logo_url' => $profil->logo ? asset($profil->logo) : null,
                'updated_at' => $profil->updated_at?->toIso8601String(),
            ],
            'total' => 1,
        ]);
    }
}
