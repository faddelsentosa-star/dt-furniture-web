<?php

namespace Database\Seeders;

use App\Models\ProfilPerusahaan;
use App\Support\DummyImageGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProfilPerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        $logoPath = 'uploads/profil/logo-dt-furniture.png';

        if (! File::exists(public_path($logoPath))) {
            $logoPath = DummyImageGenerator::generate(
                'profil',
                'logo-dt-furniture.png',
                'DT FURNITURE',
                'Fine Woodcraft & Interior',
                [31, 26, 23],
                [184, 134, 75],
                400,
                400
            );
        }

        ProfilPerusahaan::updateOrCreate(
            ['email' => 'info@dtfurniture.com'],
            [
                'nama_perusahaan' => 'DT Furniture',
                'tagline' => 'Menghadirkan Kehangatan Kayu Solid & Desain Interior Modern',
                'tentang_kami' => "DT Furniture adalah perusahaan manufaktur dan konsultan interior furniture yang berdiri dengan komitmen menghadirkan produk berbahan baku kayu jati dan mahoni pilihan berkualitas tinggi.\n\nDidukung oleh tim pengrajin berpengalaman serta desainer interior profesional, kami melayani pembuatan furniture hunian, hotel, kafe, hingga kebutuhan perkantoran custom dengan presisi tinggi dan finishing ramah lingkungan.",
                'visi' => 'Menjadi perusahaan furniture dan solusi interior custom terpercaya di Indonesia yang memadukan keindahan kayu tradisional dengan desain kontemporer.',
                'misi' => "1. Menggunakan material kayu solid legal berkualitas Grade A.\n2. Memberikan layanan desain custom yang ergonomis, estetik, dan fungsional.\n3. Menjamin ketepatan waktu produksi, pengiriman aman, dan garansi konstruksi.",
                'alamat' => 'Jl. Raya Soekarno Hatta No. 88, Tahunan, Jepara, Jawa Tengah 59427',
                'telepon' => '0812-3456-7890',
                'email' => 'info@dtfurniture.com',
                'logo' => $logoPath,
            ]
        );
    }
}
