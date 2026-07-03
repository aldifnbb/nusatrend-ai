<?php

namespace App\Interfaces\Repositories;

use App\Models\User;

interface AuthRepositoryInterface
{
    /**
     * Membuat akun pengguna baru.
     *
     * @param array $data
     * @return User
     */
    public function create(array $data): User;

    /**
     * Mencari pengguna berdasarkan email.
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User;

    /**
     * Menghapus seluruh token milik user.
     *
     * Digunakan saat proses logout.
     *
     * @param User $user
     * @return void
     */
    public function deleteTokens(User $user): void;
}
