<?php

namespace App\Models;

// Import yang benar untuk verifikasi email
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// (Baris impor Sanctum sudah dihapus dari sini)

class User extends Authenticatable implements MustVerifyEmail
{
    // Gunakan HasFactory dan Notifiable saja. HasApiTokens sudah dihapus.
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // <-- Pastikan 'role' tetap ada di sini
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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

    // --- TAMBAHAN RELASI ARSIP (TETAP ADA) ---
    /**
     * Relasi: One-to-Many
     * Satu User bisa mengupload BANYAK Arsip.
     */
    public function arsips()
    {
        return $this->hasMany(Arsip::class);
    }
}