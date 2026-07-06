<?php

namespace App\Repositories;

use App\Interfaces\Repositories\BusinessProfileRepositoryInterface;
use App\Models\BusinessProfile;

class BusinessProfileRepository implements BusinessProfileRepositoryInterface
{
    /**
     * Mengambil Business Profile berdasarkan ID User.
     */
    public function findByUserId(int $userId): ?BusinessProfile
    {
        return BusinessProfile::where('user_id', $userId)
            ->first();
    }

    /**
     * Membuat Business Profile baru.
     */
    public function create(array $data): BusinessProfile
    {
        return BusinessProfile::create($data);
    }

    /**
     * Memperbarui Business Profile.
     */
    public function update(
        BusinessProfile $businessProfile,
        array $data
    ): BusinessProfile {

        $businessProfile->update($data);

        return $businessProfile;
    }
}
