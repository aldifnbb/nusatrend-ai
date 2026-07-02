<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'category',
        'location',
        'target_market',
        'description',
    ];
    /**
     * Relationship
     * Business Profile belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
