<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MarketInsight extends Model
{
    public const TOPIC = ['source', 'region', 'category', 'keyword'];

    protected $fillable = [...self::TOPIC, 'popularity_score', 'volume', 'insight_date'];

    public function scopeCurrentMode(Builder $query): Builder
    {
        return $query->where('source', config('nusatrend.mode') === 'demo' ? '=' : '!=', 'Simulasi');
    }

    public function scopeRecent(Builder $query): Builder
    {
        return $query->currentMode()->where('insight_date', '>=', now()->subDays(3)->toDateString());
    }

    public function scopeTopic(Builder $query, array $topic): Builder
    {
        return $query->where(array_intersect_key($topic, array_flip(self::TOPIC)));
    }
}
