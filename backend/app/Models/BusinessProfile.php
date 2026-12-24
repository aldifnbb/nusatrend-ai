<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    use HasFactory;

    /**
     * Nama tabel.
     *
     * Tidak wajib dituliskan karena Laravel otomatis
     * mengenali "business_profiles".
     * Namun kita tuliskan agar lebih eksplisit.
     */
    protected $table = 'business_profiles';

    /**
     * Atribut yang boleh diisi secara mass assignment.
     */
    protected $fillable = [

        // Foreign Key
        'user_id',

        // Informasi dasar usaha
        'business_name',
        'category',
        'sub_category',
        'description',

        // Lokasi
        'province',
        'city',
        'district',
        'village', 'area_code',
        'address',

        // Informasi bisnis
        'business_scale',
        'target_market',
        'price_range',
        'established_year',
        'employee_count',

        // Media sosial
        'instagram',
        'tiktok',
        'whatsapp',
        'marketplace',

        // Branding
        'logo',
        'business_photo',
        'tagline',
    ];

    /**
     * Relasi ke User.
     *
     * Setiap Business Profile dimiliki
     * oleh satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
