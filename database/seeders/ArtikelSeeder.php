<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Support\DummyImageGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'judul' => '5 Tips Memilih Furniture Kayu Jati Berkualitas untuk Ruang Tamu',
                'kategori' => 'Tips Interior',
                'tanggal_publikasi' => now()->subDays(12)->toDateString(),
                'file' => 'tips-kayu-jati.jpg',
                'konten' => "Memilih furniture berbahan kayu jati bukan sekadar memperhatikan bentuk luar, melainkan juga tingkat kekeringan kayu dan kerapian sambungannya.\n\nPertama, pastikan kayu telah melalui proses pengeringan oven (kiln dry) agar tidak mudah melengkung atau retak saat perubahan cuaca. Kedua, periksa serat kayu jati asli yang cenderung padat dan memiliki pola alami yang hangat.\n\nKetiga, pilih finishing water-based atau natural matte agar karakter kayu tetap menonjol sekaligus aman bagi keluarga di rumah.",
            ],
            [
                'judul' => 'Panduan Merawat Sofa Kain & Kayu Solid Agar Tetap Awet Puluhan Tahun',
                'kategori' => 'Perawatan Kayu',
                'tanggal_publikasi' => now()->subDays(6)->toDateString(),
                'file' => 'perawatan-sofa-kayu.jpg',
                'konten' => "Furniture berkualitas tinggi membutuhkan perawatan rutin yang sederhana namun konsisten agar tampilannya selalu prima.\n\nUntuk bagian kayu solid, hindari paparan sinar matahari langsung secara terus-menerus dan bersihkan debu menggunakan kain microfiber kering setiap minggu. Gunakan wood polish khusus setiap 6 bulan sekali untuk menjaga kelembapan lapisan pelindung.\n\nSementara untuk pelapis sofa berbahan linen atau woven, vakum debu secara berkala dengan ujung sikat lembut dan segera bersihkan tumpahan cairan dengan cara ditepuk perlahan.",
            ],
            [
                'judul' => 'Tren Desain Minimalis Hangat untuk Hunian Modern Tahun Ini',
                'kategori' => 'Tren Furniture',
                'tanggal_publikasi' => now()->subDays(2)->toDateString(),
                'file' => 'tren-minimalis-hangat.jpg',
                'konten' => "Konsep warm minimalism kini menjadi pilihan favorit pemilik rumah modern karena mampu menghadirkan ruang yang lapang tanpa terasa kaku.\n\nKunci utama gaya ini adalah memadukan palet warna netral seperti krem, taupe, dan putih gading dengan sentuhan material kayu alami pada meja makan, credenza, serta rangka sofa.\n\nDT Furniture menghadirkan berbagai koleksi furniture custom yang dirancang proporsional untuk memaksimalkan fungsi ruang tamu maupun ruang kerja Anda.",
            ],
        ];

        foreach ($items as $item) {
            $thumbPath = 'uploads/artikel/' . $item['file'];

            if (! File::exists(public_path($thumbPath))) {
                $thumbPath = DummyImageGenerator::generate(
                    'artikel',
                    $item['file'],
                    $item['judul'],
                    'Artikel: ' . $item['kategori'],
                    [46, 52, 58],
                    [184, 134, 75]
                );
            }

            $slug = Str::slug($item['judul']);

            Artikel::updateOrCreate(
                ['slug' => $slug],
                [
                    'judul' => $item['judul'],
                    'kategori' => $item['kategori'],
                    'konten' => $item['konten'],
                    'tanggal_publikasi' => $item['tanggal_publikasi'],
                    'thumbnail' => $thumbPath,
                ]
            );
        }
    }
}
