<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    //
    protected $fillable = [
        'nama_berita',
        'keterangan_berita',
        'category_berita',
        'gambar_berita',   // tambahkan ini
        'gambar_utama',    // tambahkan ini
    ];

    protected $casts = [
        'gambar_berita' => 'array',
    ];
}
