<?php

namespace App\Repositories;

use App\Interfaces\Repositories\AuthRepositoryInterface;
use App\Models\User;

class AuthRepository implements AuthRepositoryInterface
{
    /**
     * Membuat akun pengguna baru.
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Mengambil data user berdasarkan email.
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Menghapus seluruh token user.
     */
    public function deleteTokens(User $user): void
    {
        $user->tokens()->delete();
    }
}
