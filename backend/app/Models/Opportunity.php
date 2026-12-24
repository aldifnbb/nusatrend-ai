<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Opportunity extends Model
{
    protected $fillable = ['business_id', 'insight_id', 'opportunity_score', 'popularity', 'fit', 'competition', 'risk', 'reason', 'recommendation', 'forecast', 'engine'];

    public function insight(): BelongsTo
    {
        return $this->belongsTo(MarketInsight::class, 'insight_id');
    }
}
