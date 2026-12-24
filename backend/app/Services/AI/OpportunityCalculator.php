<?php

namespace App\Services\AI;

use App\Models\BusinessProfile;
use App\Models\MarketInsight;

class OpportunityCalculator
{
    public function score(int $popularity, int $fit): int
    {
        return (int) round(0.6 * $popularity + 0.4 * $fit);
    }

    public function baseline(BusinessProfile $business, MarketInsight $trend): array
    {
        $match = $trend->category === $business->category;
        $local = $trend->region === $business->province;
        $fit = ($match ? 80 : 15) + ($local ? 15 : 0);
        $reason = $match ? "Topik ini sesuai dengan kategori {$business->category}." : "Kaitan topik ini dengan kategori {$business->category} belum jelas.";
        $reason .= $local ? ' Sumbernya mencakup provinsi usahamu.' : " Uji dulu minat pelanggan di {$business->city} karena sinyal ini berasal dari luar cakupan lokal.";
        $recommendation = $match ?
            "Tawarkan satu varian bertema {$trend->keyword} kepada {$business->target_market} di {$business->city}. Buka prapesan selama tiga hari dan catat berapa yang benar-benar memesan." :
            'Tunda promosi dengan topik ini. Pilih tren yang sesuai dengan kategori usaha atau tanyakan dahulu relevansinya kepada pelanggan.';

        return [
            'engine' => 'Aturan lokal', 'fit' => $fit, 'risk' => $match ? 'Sedang' : 'Tinggi', 'competition' => 'Belum diketahui',
            'reason' => $reason, 'recommendation' => $recommendation,
            'forecast' => $match ? 'Jika pesanan menutup biaya uji coba, lanjutkan dengan jumlah terbatas. Jika belum, evaluasi harga dan penawarannya.' : 'Belum cukup bukti untuk memperkirakan permintaan.',
        ];
    }
}
