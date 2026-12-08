<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Support\DummyImageGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_produk' => 'Sofa L Minimalis Kayu Jati Nordic',
                'kategori' => 'Sofa',
                'harga' => 6850000,
                'deskripsi' => 'Sofa sudut 3+2 dudukan dengan rangka kayu jati solid oven, busa Royal High Density, dan kain linen anti-noda warna warm beige.',
                'status_tersedia' => true,
                'file' => 'sofa-nordic.jpg',
                'rgb' => [59, 45, 36],
            ],
            [
                'nama_produk' => 'Meja Makan Jati Solid 6 Kursi',
                'kategori' => 'Meja',
                'harga' => 7400000,
                'deskripsi' => 'Set meja makan berukuran 180 x 90 cm berbahan kayu jati perhutani finishing natural matte lengkap dengan 6 kursi ergonomis.',
                'status_tersedia' => true,
                'file' => 'meja-makan-jati.jpg',
                'rgb' => [74, 52, 38],
            ],
            [
                'nama_produk' => 'Lemari Pakaian 3 Pintu Sliding Walnut',
                'kategori' => 'Lemari',
                'harga' => 5900000,
                'deskripsi' => 'Lemari pakaian pintu geser hemat ruang dengan rel aluminium senyap, cermin full-body, dan sekat laci penyimpanan terorganisir.',
                'status_tersedia' => true,
                'file' => 'lemari-sliding.jpg',
                'rgb' => [48, 39, 34],
            ],
            [
                'nama_produk' => 'Kursi Santai Lounge Rotan Sintetis',
                'kategori' => 'Kursi',
                'harga' => 2350000,
                'deskripsi' => 'Kursi santai bergaya tropis modern dengan rangka kayu mahoni dan anyaman rotan halus, ideal untuk teras maupun ruang baca.',
                'status_tersedia' => true,
                'file' => 'kursi-lounge.jpg',
                'rgb' => [85, 62, 42],
            ],
            [
                'nama_produk' => 'Dipan Tempat Tidur Queen Kayu Mahoni',
                'kategori' => 'Tempat Tidur',
                'harga' => 4750000,
                'deskripsi' => 'Rangka tempat tidur ukuran 160 x 200 cm dilengkapi headboard empuk dan dua laci penyimpanan tersembunyi di bagian bawah.',
                'status_tersedia' => true,
                'file' => 'dipan-queen.jpg',
                'rgb' => [62, 49, 45],
            ],
            [
                'nama_produk' => 'Kitchen Set & Island Table Custom HPL',
                'kategori' => 'Custom',
                'harga' => 12500000,
                'deskripsi' => 'Layanan pembuatan kitchen set custom menyesuaikan layout dapur Anda menggunakan multiplex blokmin anti-lembab dan top table granit.',
                'status_tersedia' => false,
                'file' => 'kitchen-set-custom.jpg',
                'rgb' => [42, 46, 52],
            ],
        ];

        foreach ($items as $item) {
            $fotoPath = 'uploads/produk/' . $item['file'];

            if (! File::exists(public_path($fotoPath))) {
                $fotoPath = DummyImageGenerator::generate(
                    'produk',
                    $item['file'],
                    $item['nama_produk'],
                    'Kategori: ' . $item['kategori'] . ' | DT Furniture',
                    $item['rgb'],
                    [184, 134, 75]
                );
            }

            Produk::updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                [
                    'kategori' => $item['kategori'],
                    'harga' => $item['harga'],
                    'deskripsi' => $item['deskripsi'],
                    'status_tersedia' => $item['status_tersedia'],
                    'foto' => $fotoPath,
                ]
            );
        }
    }
}
