<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'kode', 'user_id', 'nama_penerima', 'no_hp', 'alamat',
        'tanggal_antar', 'catatan', 'total', 'status',
    ];

    protected function casts(): array
    {
        return ['tanggal_antar' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Kode unik: INV-20261221-0001 (nomor urut per hari)
    public static function buatKode(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';
        $urut   = static::where('kode', 'like', $prefix . '%')->count() + 1;

        return $prefix . str_pad($urut, 4, '0', STR_PAD_LEFT);
    }
}
