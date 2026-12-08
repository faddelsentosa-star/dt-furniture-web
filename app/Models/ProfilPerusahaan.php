<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $table = 'profil_perusahaans';

    protected $fillable = [
        'nama_perusahaan',
        'tagline',
        'tentang_kami',
        'visi',
        'misi',
        'alamat',
        'telepon',
        'email',
        'logo',
    ];
}
