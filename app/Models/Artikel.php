<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    public const KATEGORI_LIST = [
        'Tips Interior',
        'Inspirasi Desain',
        'Perawatan Kayu',
        'Berita Perusahaan',
        'Tren Furniture',
    ];

    protected $table = 'artikels';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'konten',
        'tanggal_publikasi',
        'thumbnail',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'date',
    ];
}
