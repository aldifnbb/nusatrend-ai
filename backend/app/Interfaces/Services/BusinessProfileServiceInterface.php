<?php

namespace App\Interfaces\Services;

use App\Models\BusinessProfile;

interface BusinessProfileServiceInterface
{
    /**
     * Membuat Business Profile.
     */
    public function create(array $data): BusinessProfile;

    /**
     * Mengubah Business Profile.
     */
    public function update(BusinessProfile $businessProfile, array $data): BusinessProfile;

    /**
     * Mengambil Business Profile berdasarkan User ID.
     */
    public function getByUser(int $userId): ?BusinessProfile;

    /**
     * Menghapus Business Profile.
     */
    public function delete(BusinessProfile $businessProfile): bool;
}
