<?php

namespace App\Interfaces\Services;

use App\Models\User;

interface AuthServiceInterface
{
    /**
     * Registrasi akun baru.
     *
     * @param array $data
     * @return User
     */
    public function register(array @data): User;

    /**
     * Login pengguna
     *
     * Mengembalikan token Sanctum.
     *
     * @param array $credentials
     * @return array
     */
    public function login(array $credentials): array;

    /**
     * Logout pengguna.
     *
     * @param User $user
     * @return void
     */
    public function logout(User $user): void;
}
