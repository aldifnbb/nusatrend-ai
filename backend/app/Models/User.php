<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /**
     * Trait yang digunakan:
     *
     * - HasApiTokens : Membuat dan mengelola token autentikasi menggunakan Laravel Sanctum.
     * - HasFactory   : Mendukung pembuatan data dummy melalui Factory.
     * - Notifiable   : Mendukung pengiriman notifikasi (Email, Database, dll).
     */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Atribut yang disembunyikan ketika model dikonversi menjadi JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Konversi tipe data otomatis.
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

    /**
     * Relasi One-to-One dengan BusinessProfile.
     *
     * Satu User hanya memiliki satu Business Profile.
     */
    public function businessProfile()
    {
        return $this->hasOne(BusinessProfile::class);
    }
}
