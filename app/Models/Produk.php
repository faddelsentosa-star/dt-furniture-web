<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    public const KATEGORI_LIST = [
        'Sofa',
        'Meja',
        'Lemari',
        'Kursi',
        'Tempat Tidur',
        'Custom',
    ];

    protected $table = 'produks';

    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'deskripsi',
        'status_tersedia',
        'foto',
    ];

    protected $casts = [
        'harga' => 'integer',
        'status_tersedia' => 'boolean',
    ];

    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format((int) $this->harga, 0, ',', '.');
    }
}
