<?php

namespace App\Services;

use App\Interface\Repositories\AuthRepositoryInterface;
use App\Interfaces\Services\AuthServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService implements AuthServiceInterface
{
    /**
     * Constructor.
     *
     * Dependency Injection Repository Interface
     */
    public function __construct(
        protected AuthRepositoryInterface $repository
    ) {}

    /**
     * Registrasi pengguna baru.
     */
    public function register(array $data): User
    {
        // Enkripsi password sebelum disimpan
        $data['password'] = Hash::make($data['password']);

        return $this->repository->create($data);
    }

    /**
     * Login pengguna
     */
    public function login(array $credentials): array
    {
        // Cari user berdasarkan email
        $user = $this->repository->findByEmail($credentials['email']);

        // Validasi email dan password
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages( [
                'email' => ['Email atau password salah.']
            ]);
        }

        // Hapus token lama (opsional agar hanya satu sesi aktif)
        $this->repository->deleteTokens($user);

        // Generate token Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    /**
     * Logout pengguna
     */
    public function logout(User $user): void{
        $this->repository->deleteTokens($user);
    }
}
