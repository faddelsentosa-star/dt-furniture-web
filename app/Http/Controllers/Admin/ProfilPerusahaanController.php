<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use App\Support\UploadHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilPerusahaanController extends Controller
{
    public function index(): View
    {
        $profil = ProfilPerusahaan::first();

        return view('admin.profil.index', compact('profil'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProfil($request);

        $existing = ProfilPerusahaan::first();

        if ($request->hasFile('logo')) {
            if ($existing) {
                UploadHelper::delete($existing->logo);
            }
            $validated['logo'] = UploadHelper::upload($request->file('logo'), 'profil');
        }

        if ($existing) {
            $existing->update($validated);
            $message = 'Profil perusahaan berhasil diperbarui.';
        } else {
            ProfilPerusahaan::create($validated);
            $message = 'Profil perusahaan berhasil disimpan.';
        }

        return redirect()
            ->route('admin.profil.index')
            ->with('success', $message);
    }

    public function update(Request $request, ProfilPerusahaan $profil): RedirectResponse
    {
        $validated = $this->validateProfil($request);

        if ($request->hasFile('logo')) {
            UploadHelper::delete($profil->logo);
            $validated['logo'] = UploadHelper::upload($request->file('logo'), 'profil');
        }

        $profil->update($validated);

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(ProfilPerusahaan $profil): RedirectResponse
    {
        UploadHelper::delete($profil->logo);
        $profil->delete();

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    private function validateProfil(Request $request): array
    {
        return $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'tentang_kami' => ['required', 'string'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'alamat' => ['required', 'string'],
            'telepon' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'tentang_kami.required' => 'Deskripsi tentang kami wajib diisi.',
            'visi.required' => 'Visi perusahaan wajib diisi.',
            'misi.required' => 'Misi perusahaan wajib diisi.',
            'alamat.required' => 'Alamat perusahaan wajib diisi.',
            'telepon.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'email.required' => 'Email perusahaan wajib diisi.',
            'email.email' => 'Format email perusahaan tidak valid.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus jpg, jpeg, png, atau webp.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);
    }
}
