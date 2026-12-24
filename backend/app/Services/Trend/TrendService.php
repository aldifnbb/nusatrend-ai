<?php

namespace App\Services\Trend;

use App\Models\MarketInsight;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TrendService
{
    public function options(): array
    {
        return [
            'categories' => array_keys(config('industries')),
            'industries' => array_map('array_keys', config('industries')),
            'provinces' => array_keys(config('nusatrend.regions')),
            'mode' => config('nusatrend.mode'),
            'gemini' => filled(config('nusatrend.gemini_key')),
        ];
    }

    // A follow belongs to a topic, independent of which day was first bookmarked.
    public function browse(User $user, array $filters = [], ?int $limit = null): Collection
    {
        $keys = MarketInsight::TOPIC;
        $query = empty($filters['followed']) ? MarketInsight::recent() : MarketInsight::currentMode();
        foreach (['category', 'region', 'source'] as $key) {
            if (! empty($filters[$key])) {
                $query->where($key, $filters[$key]);
            }
        }
        $latest = $query->select($keys)->selectRaw('MAX(insight_date) as latest_day')->groupBy($keys);
        $items = MarketInsight::query()
            ->joinSub($latest, 'latest', function ($join) use ($keys) {
                foreach ($keys as $key) {
                    $join->on('market_insights.'.$key, '=', 'latest.'.$key);
                }
                $join->on('market_insights.insight_date', '=', 'latest.latest_day');
            })
            ->leftJoin('followed_topics as bookmarks', function ($join) use ($user, $keys) {
                $join->where('bookmarks.user_id', '=', $user->id);
                foreach ($keys as $key) {
                    $join->on('market_insights.'.$key, '=', 'bookmarks.'.$key);
                }
            })
            ->when(! empty($filters['followed']), fn ($q) => $q->whereNotNull('bookmarks.id'))
            ->select('market_insights.*', 'bookmarks.id as bookmark_id');
        if ($business = $user->businessProfile) {
            $items->orderByRaw('CASE WHEN market_insights.category = ? THEN 0 ELSE 1 END', [$business->category])
                ->orderByRaw('CASE WHEN market_insights.region = ? THEN 0 ELSE 1 END', [$business->province]);
        }
        if ($limit !== null) {
            $items->limit($limit);
        }

        return $items->orderByDesc('popularity_score')->orderByDesc('insight_date')->orderBy('market_insights.id')
            ->get()->each(function ($item) {
                $item->followed = $item->bookmark_id !== null;
                unset($item->bookmark_id);
                $item->legacy = $item->source !== 'Simulasi' && $item->reference_volume === null;
                $item->stale = $item->insight_date < today()->subDays(3)->toDateString();
            });
    }

    public function series(MarketInsight $item): Collection
    {
        return MarketInsight::topic($item->only(MarketInsight::TOPIC))
            ->when($item->reference_volume === null, fn ($q) => $q->whereNull('reference_volume'), fn ($q) => $q->whereNotNull('reference_volume'))
            ->where('insight_date', '<=', $item->insight_date)
            ->orderByDesc('insight_date')->limit(30)->get(['insight_date', 'popularity_score', 'volume', 'reference_volume', 'sample_size'])->reverse()->values();
    }

    public function follow(User $user, MarketInsight $item, bool $follow): void
    {
        $key = ['user_id' => $user->id, ...$item->only(MarketInsight::TOPIC)];
        $table = DB::table('followed_topics');
        if ($follow) {
            $table->insertOrIgnore($key);
        } else {
            $table->where($key)->delete();
        }
    }
}
