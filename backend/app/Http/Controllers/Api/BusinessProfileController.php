<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use App\Http\Requests\BusinessProfileRequest;
use App\Http\Resources\BusinessProfileResource;
use App\Interfaces\Services\BusinessProfileServiceInterface;
use Illuminate\Http\Request;

class BusinessProfileController extends Controller
{
    /**
     * Dependency Injection Service Interface.
     */
    public function __construct(
        protected BusinessProfileServiceInterface $service
    ) {}

    /**
     * Menampilkan Business Profile milik user yang sedang login.
     */
    public function index(Request $request)
    {
        $businessProfile = $this->service->getByUser($request->user()->id);

        return ApiResponse::success(
            'Business profile berhasil diambil.',
            new BusinessProfileResource($businessProfile)
        );
    }

    /**
     * Menyimpan Business Profile baru.
     */
    public function store(BusinessProfileRequest $request)
    {
        $data = $request->validated();

        // Menambahkan user_id dari user yang sedang login
        $data['user_id'] = $request->user()->id;

        $businessProfile = $this->service->create($data);

        return ApiResponse::success(
            'Business profile berhasil diambil.',
            new BusinessProfileResource($businessProfile)
        );
    }

        /**
     * Memperbarui Business Profile.
     *
     * Route:
     * PUT /api/v1/business-profile/{id}
     */
    public function update(
        BusinessProfileRequest $request,
        int $id
    ) {
        // Mengambil Business Profile milik user
        $businessProfile = $this->service->getByUser($request->user()->id);

        // Jika data tidak ditemukan
        if (!$businessProfile || $businessProfile->id !== $id) {
            return ApiResponse::error(
                'Business profile tidak ditemukan.',
                null,
                404
            );
        }

        // Update data
        $businessProfile = $this->service->update(
            $businessProfile,
            $request->validated()
        );

        return ApiResponse::success(
            'Business profile berhasil diambil.',
            new BusinessProfileResource($businessProfile)
        );
    }

    /**
     * Menghapus Business Profile.
     *
     * Route:
     * DELETE /api/v1/business-profile/{id}
     */
    public function destroy(
        Request $request,
        int $id
    ) {
        // Mengambil Business Profile milik user
        $businessProfile = $this->service->getByUser($request->user()->id);

        // Validasi kepemilikan data
        if (!$businessProfile || $businessProfile->id !== $id) {
            return ApiResponse::error(
                'Business profile tidak ditemukan.',
                null,
                404
            );
        }

        // Hapus data
        $this->service->delete($businessProfile);

        return ApiResponse::success(
            'Business profile berhasil dihapus.'
        );
    }
}
