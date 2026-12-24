<?php

return [
    'mode' => env('TREND_MODE', 'live'),
    'gemini_key' => env('GEMINI_API_KEY'),
    'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
    // First party taxonomy for Google Trends matching and Indonesian Wikipedia article titles.
    'topics' => [
        'Kuliner' => ['Kopi', 'Matcha', 'Bakso', 'Seblak', 'Rendang', 'Sate', 'Teh', 'Soto', 'Es krim', 'Martabak', 'Cokelat', 'Nasi goreng'],
        'Fashion' => ['Batik', 'Hijab', 'Sepatu', 'Kemeja', 'Kebaya', 'Jaket', 'Tas', 'Celana jin'],
        'Kerajinan' => ['Tenun', 'Anyaman', 'Keramik', 'Ukiran', 'Ulos', 'Rotan', 'Gerabah', 'Rajut'],
        'Ritel' => ['Kosmetik', 'Parfum', 'Sabun', 'Beras', 'Minyak goreng', 'Susu', 'Ponsel', 'Promo'],
        'Jasa' => ['Fotografi', 'Pariwisata', 'Desain grafis', 'Binatu', 'Percetakan', 'Katering'],
    ],
    'regions' => [
        'Aceh' => 'AC', 'Sumatera Utara' => 'SU', 'Sumatera Barat' => 'SB', 'Riau' => 'RI', 'Jambi' => 'JA', 'Sumatera Selatan' => 'SS',
        'Bengkulu' => 'BE', 'Lampung' => 'LA', 'Kepulauan Bangka Belitung' => 'BB', 'Kepulauan Riau' => 'KR',
        'DKI Jakarta' => 'JK', 'Jawa Barat' => 'JB', 'Jawa Tengah' => 'JT', 'DI Yogyakarta' => 'YO', 'Jawa Timur' => 'JI', 'Banten' => 'BT',
        'Bali' => 'BA', 'Nusa Tenggara Barat' => 'NB', 'Nusa Tenggara Timur' => 'NT', 'Kalimantan Barat' => 'KB', 'Kalimantan Tengah' => 'KT',
        'Kalimantan Selatan' => 'KS', 'Kalimantan Timur' => 'KI', 'Kalimantan Utara' => 'KU', 'Sulawesi Utara' => 'SA', 'Sulawesi Tengah' => 'ST',
        'Sulawesi Selatan' => 'SN', 'Sulawesi Tenggara' => 'SG', 'Gorontalo' => 'GO', 'Sulawesi Barat' => 'SR', 'Maluku' => 'MA',
        'Maluku Utara' => 'MU', 'Papua' => 'PA', 'Papua Barat' => 'PB', 'Papua Tengah' => 'PT', 'Papua Selatan' => 'PS',
        'Papua Pegunungan' => 'PE', 'Papua Barat Daya' => 'PD',
    ],
];
