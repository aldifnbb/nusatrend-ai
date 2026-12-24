<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AIAnalysis extends Model
{
    use HasFactory;

    /**
     * Nama tabel.
     *
     * Tidak wajib dituliskan karena Laravel
     * otomatis mengenali "ai_analyses",
     * namun dibuat eksplisit agar lebih jelas.
     */
    protected $table = 'ai_analyses';

    /**
     * Field yang boleh diisi secara mass assignment.
     */
    protected $fillable = [

        'business_profile_id',

        'digital_score',

        'analysis_result',

        'analysis_version',

        'analyzed_at',
    ];

    /**
     * Casting atribut.
     */
    protected function casts(): array
    {
        return [

            /**
             * Otomatis mengubah JSON
             * menjadi array PHP.
             */
            'analysis_result' => 'array',

            /**
             * Otomatis menjadi object Carbon.
             */
            'analyzed_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke Business Profile.
     *
     * Setiap AI Analysis dimiliki
     * oleh satu Business Profile.
     */
    public function businessProfile()
    {
        return $this->belongsTo(
            BusinessProfile::class
        );
    }
}
