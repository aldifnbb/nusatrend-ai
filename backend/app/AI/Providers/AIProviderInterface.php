<?php

namespace App\AI\Providers;

use App\Models\BusinessProfile;

interface AIProviderInterface
{
    /**
     * Melakukan analisis terhadap
     * Business Profile.
     *
     * Mengembalikan hasil analisis
     * dalam bentuk array.
     *
     * @param BusinessProfile $businessProfile
     * @return array
     */
    public function analyze(
        BusinessProfile $businessProfile
    ): array;
}
