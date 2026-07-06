<?php

namespace App\Http\Requests;

class UpdateBusinessProfileRequest extends StoreBusinessProfileRequest
{
    /**
     * Saat ini aturan validasi Update
     * sama dengan Store.
     *
     * Jika di masa depan terdapat
     * perbedaan validasi, method
     * rules() dapat dioverride.
     */
}
