<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class UploadHelper
{
    /**
     * Simpan file gambar ke public/uploads/{modul}/ dan kembalikan path relatifnya.
     */
    public static function upload(UploadedFile $file, string $modul): string
    {
        $cleanModul = trim($modul, '/\\');
        $destination = public_path('uploads' . DIRECTORY_SEPARATOR . $cleanModul);

        File::ensureDirectoryExists($destination);

        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = time() . '_' . Str::random(8) . '.' . $extension;

        $file->move($destination, $filename);

        return 'uploads/' . $cleanModul . '/' . $filename;
    }

    /**
     * Hapus file gambar lama dari public/uploads/ jika masih ada di disk.
     */
    public static function delete(?string $relativePath): void
    {
        if (! $relativePath || ! str_starts_with($relativePath, 'uploads/')) {
            return;
        }

        $fullPath = public_path($relativePath);

        if (File::exists($fullPath) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }

    /**
     * Konversi file gambar lokal menjadi data URI base64 agar DomPDF merender stabil di semua OS.
     */
    public static function toDataUri(?string $relativePath): ?string
    {
        if (! $relativePath) {
            return null;
        }

        $fullPath = public_path($relativePath);

        if (! File::exists($fullPath) || ! File::isFile($fullPath)) {
            return null;
        }

        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            default => 'image/png',
        };

        $contents = File::get($fullPath);

        return 'data:' . $mime . ';base64,' . base64_encode($contents);
    }
}
