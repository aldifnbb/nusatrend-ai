<?php

namespace App\Repositories;

use App\Interfaces\Repositories\AuthRepositoryInterface;
use App\Models\User;

class AuthRepository implements AuthRepositoryInterface
{
    /**
     * Menyimpan data pengguna baru ke database.
     *
     * Method ini dipanggil oleh AuthService
     * setelah seluruh proses validasi selesai.
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Mengambil data pengguna berdasarkan alamat email.
     *
     * Digunakan saat proses login
     * untuk melakukan verifikasi password.
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Menghapus seluruh token autentikasi milik pengguna.
     *
     * Digunakan ketika proses logout
     * agar seluruh sesi login pengguna menjadi tidak aktif.
     */
    public function deleteTokens(User $user): void
    {
        $user->tokens()->delete();
    }
}
