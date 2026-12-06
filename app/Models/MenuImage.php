<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MenuImage extends Model
{
    protected $fillable = ['menu_makanan_id', 'path'];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(MenuMakanan::class, 'menu_makanan_id');
    }

    // URL publik gambar: /storage/menu-images/xxx.jpg
    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
