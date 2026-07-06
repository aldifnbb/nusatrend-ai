<?php

namespace App\Interfaces\Repositories;

use App\Models\BusinessProfile;

interface BusinessProfileRepositoryInterface
{
    /**
     * Mengambil Business Profile
     * berdasarkan ID User.
     *
     * @param int $userId
     * @return BusinessProfile|null
     */
    public function findByUserId(int $userId): ?BusinessProfile;

    /**
     * Membuat Business Profile baru.
     *
     * @param array $data
     * @return BusinessProfile
     */
    public function create(array $data): BusinessProfile;

    /**
     * Memperbarui Business Profile.
     *
     * @param BusinessProfile $businessProfile
     * @param array $data
     * @return BusinessProfile
     */
    public function update(
        BusinessProfile $businessProfile,
        array $data
    ): BusinessProfile;
}
