<?php

namespace App\Interfaces\Services;

use App\Models\BusinessProfile;
use App\Models\User;

interface BusinessProfileServiceInterface
{
    /**
     * Mengambil Business Profile milik user.
     *
     * @param User $user
     * @return BusinessProfile|null
     */
    public function getProfile(User $user): ?BusinessProfile;

    /**
     * Membuat Business Profile baru.
     *
     * @param User $user
     * @param array $data
     * @return BusinessProfile
     */
    public function createProfile(
        User $user,
        array $data
    ): BusinessProfile;

    /**
     * Memperbarui Business Profile.
     *
     * @param User $user
     * @param array $data
     * @return BusinessProfile
     */
    public function updateProfile(
        User $user,
        array $data
    ): BusinessProfile;
}
