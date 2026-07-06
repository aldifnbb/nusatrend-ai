<?php

namespace App\Services;

use App\Interfaces\Repositories\AuthRepositoryInterface;
use App\Interfaces\Services\AuthServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService implements AuthServiceInterface
{
    /**
     * Constructor.
     *
     * Menggunakan Dependency Injection agar Service
     * tidak bergantung langsung pada Repository.
     */
    public function __construct(
        protected AuthRepositoryInterface $repository
    ) {}

    /**
     * Melakukan registrasi pengguna baru.
     *
     * Password akan dienkripsi terlebih dahulu sebelum
     * data disimpan ke dalam database.
     *
     * @param array $data
     * @return User
     */
    public function register(array $data): User
    {
        // Enkripsi password sebelum disimpan
        $data['password'] = Hash::make($data['password']);

        // Simpan data pengguna melalui Repository
        return $this->repository->create($data);
    }

    /**
     * Melakukan autentikasi pengguna.
     *
     * Jika email dan password valid,
     * maka sistem akan membuat token Sanctum baru.
     *
     * @param array $credentials
     * @return array
     *
     * @throws ValidationException
     */
    public function login(array $credentials): array
    {
        // Cari pengguna berdasarkan email
        $user = $this->repository->findByEmail($credentials['email']);

        // Validasi email dan password
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        // Hapus seluruh token lama agar hanya ada satu sesi login aktif
        $this->repository->deleteTokens($user);

        // Membuat token autentikasi baru menggunakan Laravel Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    /**
     * Melakukan proses logout pengguna.
     *
     * Seluruh token autentikasi pengguna akan dihapus
     * sehingga sesi login menjadi tidak berlaku.
     *
     * @param User $user
     * @return void
     */
    public function logout(User $user): void
    {
        $this->repository->deleteTokens($user);
    }
}   
