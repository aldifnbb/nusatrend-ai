<?php

namespace App\Http\Controllers\API;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBusinessProfileRequest;
use App\Http\Requests\UpdateBusinessProfileRequest;
use App\Interfaces\Services\BusinessProfileServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusinessProfileController extends Controller
{
    /**
     * Constructor.
     *
     * Dependency Injection Business Profile Service Interface.
     */
    public function __construct(
        protected BusinessProfileServiceInterface $businessProfileService
    ) {}

    /**
     * Mengambil Business Profile milik user yang sedang login.
     */
    public function index(Request $request): JsonResponse
    {
        $businessProfile = $this->businessProfileService
            ->getProfile($request->user());

        return ApiResponse::success(
            'Business Profile berhasil diambil.',
            $businessProfile
        );
    }

    /**
     * Membuat Business Profile baru.
     */
    public function store(
        StoreBusinessProfileRequest $request
    ): JsonResponse {

        $businessProfile = $this->businessProfileService
            ->createProfile(
                $request->user(),
                $request->validated()
            );

        return ApiResponse::success(
            'Business Profile berhasil dibuat.',
            $businessProfile,
            201
        );
    }

    /**
     * Memperbarui Business Profile.
     */
    public function update(
        UpdateBusinessProfileRequest $request
    ): JsonResponse {

        $businessProfile = $this->businessProfileService
            ->updateProfile(
                $request->user(),
                $request->validated()
            );

        return ApiResponse::success(
            'Business Profile berhasil diperbarui.',
            $businessProfile
        );
    }
}
