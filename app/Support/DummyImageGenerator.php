<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class DummyImageGenerator
{
    /**
     * Buat gambar PNG sederhana berbasis PHP GD ke public/uploads/{modul}/{filename}.
     */
    public static function generate(
        string $modul,
        string $filename,
        string $title,
        string $subtitle = 'DT Furniture',
        array $bgRgb = [59, 45, 36],
        array $accentRgb = [184, 134, 75],
        int $width = 800,
        int $height = 520
    ): string {
        $dir = public_path('uploads' . DIRECTORY_SEPARATOR . $modul);
        File::ensureDirectoryExists($dir);

        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;
        $relativePath = 'uploads/' . $modul . '/' . $filename;

        // Jangan menimpa gambar asli yang sudah tersedia di disk
        if (File::exists($fullPath) && File::size($fullPath) > 0) {
            return $relativePath;
        }

        if (! function_exists('imagecreatetruecolor')) {
            return $relativePath;
        }

        $img = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($img, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
        $accent = imagecolorallocate($img, $accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $panel = imagecolorallocate($img, min(255, $bgRgb[0] + 18), min(255, $bgRgb[1] + 16), min(255, $bgRgb[2] + 14));
        $white = imagecolorallocate($img, 255, 255, 255);
        $cream = imagecolorallocate($img, 242, 232, 217);

        imagefilledrectangle($img, 0, 0, $width, $height, $bg);
        imagefilledrectangle($img, 36, 36, $width - 37, $height - 37, $panel);
        imagerectangle($img, 36, 36, $width - 37, $height - 37, $accent);
        imagefilledrectangle($img, 36, 36, $width - 37, 54, $accent);

        // Decorative furniture silhouette block
        $cx = (int) ($width / 2);
        $cy = (int) ($height / 2) - 20;
        imagefilledrectangle($img, $cx - 120, $cy - 45, $cx + 120, $cy + 25, $accent);
        imagefilledrectangle($img, $cx - 105, $cy + 25, $cx - 90, $cy + 65, $cream);
        imagefilledrectangle($img, $cx + 90, $cy + 25, $cx + 105, $cy + 65, $cream);

        // Centered built-in text labels
        $cleanTitle = substr($title, 0, 48);
        $cleanSub = substr($subtitle, 0, 54);

        $titleX = max(50, (int) (($width - (strlen($cleanTitle) * 9)) / 2));
        $subX = max(50, (int) (($width - (strlen($cleanSub) * 7)) / 2));

        imagestring($img, 5, $titleX, $height - 120, $cleanTitle, $white);
        imagestring($img, 3, $subX, $height - 92, $cleanSub, $cream);

        imagepng($img, $fullPath);
        imagedestroy($img);

        return $relativePath;
    }
}
