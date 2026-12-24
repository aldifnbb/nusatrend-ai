<?php

namespace App\Repositories;

use App\Models\Campaign;
use App\Models\History;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class InsightRepository
{
    public function opportunities(User $user): Builder
    {
        return Opportunity::with('insight')->where('business_id', $user->businessProfile?->id)->latest('id');
    }

    public function campaigns(User $user): Builder
    {
        return Campaign::with('opportunity.insight')
            ->whereHas('opportunity', fn ($q) => $q->where('business_id', $user->businessProfile?->id))
            ->latest('id');
    }

    public function history(User $user): Builder
    {
        return History::with('opportunity.insight')->where('user_id', $user->id)->latest('id');
    }

    public function saveAnalysis(User $user, array $data): Opportunity
    {
        return DB::transaction(function () use ($user, $data) {
            $opportunity = Opportunity::create([...$data, 'business_id' => $user->businessProfile->id]);
            History::create(['user_id' => $user->id, 'opportunity_id' => $opportunity->id, 'activity' => 'analysis']);

            return $opportunity->load('insight');
        });
    }

    public function saveCampaign(User $user, Opportunity $opportunity, array $data): Campaign
    {
        return DB::transaction(function () use ($user, $opportunity, $data) {
            $campaign = Campaign::create([...$data, 'opportunity_id' => $opportunity->id]);
            History::create(['user_id' => $user->id, 'opportunity_id' => $opportunity->id, 'activity' => 'campaign']);

            return $campaign->load('opportunity.insight');
        });
    }
}
