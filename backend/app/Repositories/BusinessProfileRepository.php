<?php

namespace App\Repositories;

use App\Interfaces\Repositories\BusinessProfileRepositoryInterface;
use App\Models\BusinessProfile;

class BusinessProfileRepository implements BusinessProfileRepositoryInterface
{
    /**
     * Simpan Business Profile baru.
     */
    public function create(array $data): BusinessProfile
    {
        return BusinessProfile::create($data);
    }

    /**
     * Perbarui Business Profile.
     */
    public function update(BusinessProfile $businessProfile, array $data): BusinessProfile
    {
        $businessProfile->update($data);

        return $businessProfile->fresh();
    }

    /**
     * Ambil Business Profile milik user.
     */
    public function findByUser(int $userId): ?BusinessProfile
    {
        return BusinessProfile::where('user_id', $userId)->first();
    }

    /**
     * Hapus Business Profile.
     */
    public function delete(BusinessProfile $businessProfile): bool
    {
        return $businessProfile->delete();
    }
}
