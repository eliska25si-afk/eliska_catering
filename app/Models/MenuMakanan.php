<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuMakanan extends Model
{
    protected $fillable = [
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi'
    ];

    // Satu menu memiliki banyak gambar (Multiple Upload)
    public function images(): HasMany
    {
        return $this->hasMany(MenuImage::class, 'menu_makanan_id');
    }
}
