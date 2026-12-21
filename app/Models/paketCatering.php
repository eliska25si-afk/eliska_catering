<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PaketCatering extends Model
{
    protected $fillable = [
        'nama_paket',
        'jenis',
        'harga',
        'deskripsi'
    ];

    // Satu paket memiliki banyak gambar (Multiple Upload)
    public function images(): HasMany
    {
        return $this->hasMany(PaketImage::class, 'paket_catering_id');
    }

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'paket_catering_id');
    }

    // Gambar utama paket: foto upload dulu, jika belum ada pakai ilustrasi sesuai jenis paket
    public function fotoUrl(): string
    {
        $img = $this->images->last(); // foto terbaru
        if ($img) {
            return $img->url();
        }

        $slug = Str::slug($this->jenis);                    // contoh: paket-makanan
        $file = 'images/menu/' . $slug . '.svg';

        return asset(file_exists(public_path($file)) ? $file : 'images/menu/paket-makanan.svg');
    }
}
