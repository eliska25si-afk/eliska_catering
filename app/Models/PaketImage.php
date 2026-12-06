<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PaketImage extends Model
{
    protected $fillable = ['paket_catering_id', 'path'];

    public function paket(): BelongsTo
    {
        return $this->belongsTo(PaketCatering::class, 'paket_catering_id');
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}