<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Interfaces\Services\AuthServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /**
     * Constructor
     *
     * Dependency Injection AuthServiceInterface.
     */
    public function __construct(
        protected AuthServiceInterface $authService
    ) {}

    /**
     * Registrasi pengguna baru
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        // Ambil data yang sudah lolos validasi
        $user = $this->authService->register(
            $request->validated()
        );

        return ApiResponse::success(
            'Registrasi berhasil.',
            $user,
            201
        );
    }

    /**
     * Login pengguna
     */
    public function login(LoginRequest $request): JsonResponse
    {
        // Service akan memverifikasi email & password
        // lalu menghasilkan Sanctum Token.
        $data = $this->authService->login(
            $request->validated()
        );

        return ApiResponse::success(
            'Login berhasil.',
            $data
        );
    }

    /**
     * Mengambil informasi user yang sedang login
     */
    public function me(Request $request): JsonResponse
    {
        return ApiResponse::success(
            'Data pengguna berhasil diambil.',
            $request->user()
        );
    }

    /**
     * Logout pengguna
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout(
            $request->user()
        );

        return ApiResponse::success(
            'Logout berhasil'
        );
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
        ], ['email.unique' => 'Email sudah digunakan.']);
        $user->fill($data);
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        return ApiResponse::success('Profil diperbarui.', $user);
    }
}
