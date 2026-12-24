<?php

namespace App\Interfaces\Repositories;

use App\Models\AIAnalysis;

interface AIAnalysisRepositoryInterface
{
    /**
     * Mengambil AI Analysis berdasarkan
     * Business Profile ID.
     *
     * @param int $businessProfileId
     * @return AIAnalysis|null
     */
    public function findByBusinessProfileId(
        int $businessProfileId
    ): ?AIAnalysis;

    /**
     * Menyimpan hasil AI Analysis.
     *
     * @param array $data
     * @return AIAnalysis
     */
    public function create(
        array $data
    ): AIAnalysis;

    /**
     * Memperbarui hasil AI Analysis.
     *
     * @param AIAnalysis $analysis
     * @param array $data
     * @return AIAnalysis
     */
    public function update(
        AIAnalysis $analysis,
        array $data
    ): AIAnalysis;

    /**
     * Menghapus AI Analysis.
     *
     * @param AIAnalysis $analysis
     * @return void
     */
    public function delete(
        AIAnalysis $analysis
    ): void;
}
