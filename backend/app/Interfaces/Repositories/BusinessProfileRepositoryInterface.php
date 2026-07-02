<?php

namespace App\Interfaces\Repositories;

use App\Models\BusinessProfile;

interface BusinessProfileRepositoryInterface
{
    /**
     * Membuat data Business Profile baru.
     */
    public function create(array $data): BusinessProfile;

    /**
     * Mengubah data Business Profile.
     */
    public function update(BusinessProfile $businessProfile, array $data): BusinessProfile;

    /**
     * Mengambil Business Profile berdasarkan User ID.
     */
    public function findByUser(int $userId): ?BusinessProfile;

    /**
     * Menghapus Business Profile.
     */
    public function delete(BusinessProfile $businessProfile): bool;
}
