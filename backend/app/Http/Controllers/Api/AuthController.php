<?php

namespace App\Http\Controllers\API;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Interfaces\Services\AuthServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
}

