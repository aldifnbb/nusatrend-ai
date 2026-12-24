<?php

namespace App\Repositories;

use App\Interfaces\Repositories\AIAnalysisRepositoryInterface;
use App\Models\AIAnalysis;

class AIAnalysisRepository implements AIAnalysisRepositoryInterface
{
    /**
     * Mengambil AI Analysis berdasarkan Business Profile ID.
     */
    public function findByBusinessProfileId(
        int $businessProfileId
    ): ?AIAnalysis {

        return AIAnalysis::where(
            'business_profile_id',
            $businessProfileId
        )->first();
    }

    /**
     * Menyimpan hasil AI Analysis.
     */
    public function create(
        array $data
    ): AIAnalysis {

        return AIAnalysis::create($data);
    }

    /**
     * Memperbarui hasil AI Analysis.
     */
    public function update(
        AIAnalysis $analysis,
        array $data
    ): AIAnalysis {

        $analysis->update($data);

        return $analysis;
    }

    /**
     * Menghapus AI Analysis.
     */
    public function delete(
        AIAnalysis $analysis
    ): void {

        $analysis->delete();
    }
}
