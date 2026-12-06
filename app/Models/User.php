<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'email', 'password', 'role', 'google_id', 'avatar', 'photo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PELANGGAN = 'pelanggan';

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    // URL foto profil: prioritas foto upload, lalu avatar Google, jika tidak ada -> null
    public function photoUrl(): ?string
    {
        if ($this->photo) {
            return Storage::disk('public')->url($this->photo);
        }

        return $this->avatar ?: null;
    }

    public function roleLabel(): string
    {
        return $this->isAdmin() ? 'Admin' : 'Pelanggan';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
