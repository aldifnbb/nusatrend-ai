<?php

namespace App\Interfaces\Services;

use App\Models\AIAnalysis;
use App\Models\BusinessProfile;

interface AIAnalysisServiceInterface
{
    /**
     * Mengambil hasil AI Analysis
     * berdasarkan Business Profile.
     *
     * @param BusinessProfile $businessProfile
     * @return AIAnalysis|null
     */
    public function getAnalysis(
        BusinessProfile $businessProfile
    ): ?AIAnalysis;

    /**
     * Membuat hasil AI Analysis baru.
     *
     * @param BusinessProfile $businessProfile
     * @return AIAnalysis
     */
    public function generateAnalysis(
        BusinessProfile $businessProfile
    ): AIAnalysis;

    /**
     * Melakukan analisis ulang.
     *
     * @param BusinessProfile $businessProfile
     * @return AIAnalysis
     */
    public function regenerateAnalysis(
        BusinessProfile $businessProfile
    ): AIAnalysis;

    /**
     * Menghapus AI Analysis.
     *
     * @param BusinessProfile $businessProfile
     * @return void
     */
    public function deleteAnalysis(
        BusinessProfile $businessProfile
    ): void;
}
