<?php

namespace Database\Seeders;

use App\Models\Galeri;
use App\Support\DummyImageGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'judul' => 'Proyek Interior Ruang Tamu Villa Lembang',
                'keterangan' => 'Pemasangan paket sofa L kayu jati, coffee table marmer, dan panel dinding kayu custom.',
                'file' => 'galeri-villa-lembang.jpg',
                'rgb' => [55, 42, 34],
            ],
            [
                'judul' => 'Set Meja Makan & Credenza Apartemen Kemang',
                'keterangan' => 'Pengiriman dan instalasi meja makan jati 6 kursi dengan finishing natural satin.',
                'file' => 'galeri-kemang.jpg',
                'rgb' => [68, 53, 41],
            ],
            [
                'judul' => 'Custom Wardrobe & Study Desk Residence BSD',
                'keterangan' => 'Pembuatan lemari pakaian 3 pintu full-plafon dan meja kerja ergonomis.',
                'file' => 'galeri-wardrobe-bsd.jpg',
                'rgb' => [44, 48, 54],
            ],
            [
                'judul' => 'Furniture Cafe & Lounge Kayu Solid Yogyakarta',
                'keterangan' => 'Produksi 20 set meja kafe kayu solid dan kursi lounge rotan untuk area indoor.',
                'file' => 'galeri-cafe-jogja.jpg',
                'rgb' => [76, 56, 40],
            ],
        ];

        foreach ($items as $item) {
            $fotoPath = 'uploads/galeri/' . $item['file'];

            if (! File::exists(public_path($fotoPath))) {
                $fotoPath = DummyImageGenerator::generate(
                    'galeri',
                    $item['file'],
                    $item['judul'],
                    'Dokumentasi Proyek DT Furniture',
                    $item['rgb'],
                    [184, 134, 75]
                );
            }

            Galeri::updateOrCreate(
                ['judul' => $item['judul']],
                [
                    'keterangan' => $item['keterangan'],
                    'foto' => $fotoPath,
                ]
            );
        }
    }
}
