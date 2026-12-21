<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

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

    // Gambar utama: foto upload admin lebih dulu; jika belum ada pakai ilustrasi bawaan
    public function fotoUrl(): string
    {
        $img = $this->images->last(); // foto terbaru
        if ($img) {
            return $img->url();
        }

        $file = 'images/menu/' . Str::slug($this->nama_menu) . '.svg';
        if (file_exists(public_path($file))) {
            return asset($file);
        }

        return asset('images/menu/' . Str::slug($this->kategori ?: 'makanan') . '.svg');
    }
}
