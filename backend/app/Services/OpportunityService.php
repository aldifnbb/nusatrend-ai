<?php

namespace App\Services;

use App\Models\MarketInsight;
use App\Models\Opportunity;
use App\Models\User;
use App\Repositories\InsightRepository;
use App\Services\AI\GeminiClient;
use App\Services\AI\OpportunityCalculator;
use App\Services\Trend\TrendService;
use Illuminate\Validation\ValidationException;

class OpportunityService
{
    public function __construct(private TrendService $trends, private GeminiClient $ai, private OpportunityCalculator $calculator, private InsightRepository $repository) {}

    public function generate(User $user, array $data): Opportunity
    {
        $business = $user->businessProfile;
        if (! $business || $business->id !== (int) $data['business_id']) {
            throw ValidationException::withMessages(['business_id' => 'Lengkapi profil usahamu terlebih dahulu.']);
        }
        $trend = isset($data['insight_id']) ? MarketInsight::recent()->findOrFail($data['insight_id']) : $this->trends->browse($user, limit: 1)->first();
        if (! $trend) {
            throw ValidationException::withMessages(['insight_id' => 'Belum ada data tren terbaru.']);
        }
        $analysis = $this->ai->generate($user, 'analysis', ['trend' => $trend->only([...MarketInsight::TOPIC, 'insight_date', 'popularity_score']),
            'series' => $this->trends->series($trend)->take(-7)->values()])
            ?? $this->calculator->baseline($business, $trend);

        return $this->repository->saveAnalysis($user, [...$analysis, 'insight_id' => $trend->id, 'popularity' => $trend->popularity_score,
            'opportunity_score' => $this->calculator->score($trend->popularity_score, $analysis['fit'])]);
    }
}
