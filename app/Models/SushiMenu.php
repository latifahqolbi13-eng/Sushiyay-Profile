<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SushiMenu extends Model
{
    protected $fillable = [
        'nama_menu',
        'kategori',
        'deskripsi',
        'harga',
        'gambar_url',
        'is_rekomendasi',
    ];
}
