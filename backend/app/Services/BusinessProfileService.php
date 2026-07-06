<?php

namespace App\Services;

use App\Interfaces\Repositories\BusinessProfileRepositoryInterface;
use App\Interfaces\Services\BusinessProfileServiceInterface;
use App\Models\BusinessProfile;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class BusinessProfileService implements BusinessProfileServiceInterface
{
    /**
     * Constructor
     *
     * Dependency Injection Repository
     */
    public function __construct(
        protected BusinessProfileRepositoryInterface $repository
    ) {}

    /**
     * Mengambil Business Profile miliki user.
     */
    public function getProfile(User $user): ?BusinessProfile
    {
        return $this->repository->findByUserId($user->id);
    }

    /**
     * Membuat Business Profile baru
     */
    public function createProfile(
        User $user,
        array $data
    ): BusinessProfile {

        /**
         * Pastikan user belum memiliki
         * Business Profile
         */
        $existingProfile = $this->repository->findByUserId($user->id);

        if ($existingProfile) {
            throw ValidationException::withMessages([
                'business_profile' => [
                    'Business Profile sudah dibuat.'
                ]
            ]);
        }

        /**
         * Hubungkan Business Profile
         * dengan user yang sedang login.
         */
        $data['user_id'] = $user->id;

        return $this->repository->create($data);
    }

    /**
     * Memperbarui Business Profile
     */
    public function updateProfile(
        User $user,
        array $data
    ): BusinessProfile {

        /**
         * Ambil Business Profile user.
         */
        $businessProfile = $this->repository->findByUserId($user->id);

        if (!$businessProfile) {
            throw ValidationException::withMessages([
                'business_profile' => [
                    'Business Profile belum tersedia.'
                ]
            ]);
        }

        return $this->repository->update(
            $businessProfile,
            $data
        );
    }
}
