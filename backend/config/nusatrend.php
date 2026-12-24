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
        'Ritel' => ['Minimarket', 'Pasar swalayan', 'Toko kelontong', 'Sabun', 'Promo', 'Sembako'],
        'Jasa' => ['Fotografi', 'Desain grafis', 'Binatu', 'Percetakan', 'Katering', 'Laundry'],
        'Kecantikan' => ['Kosmetik', 'Parfum', 'Lipstik', 'Salon kecantikan', 'Perawatan kulit'],
        'Otomotif' => ['Sepeda motor', 'Mobil', 'Ban', 'Bengkel', 'Mobil listrik'],
        'Teknologi' => ['Laptop', 'Ponsel', 'Komputer', 'Kamera', 'Elektronik'],
        'Rumah dan dekorasi' => ['Meja', 'Kursi', 'Lemari', 'Lampu', 'Furnitur'],
        'Pertanian dan pangan' => ['Beras', 'Kakao', 'Susu', 'Pupuk', 'Padi'],
        'Wisata dan penginapan' => ['Hotel', 'Pariwisata', 'Hostel', 'Vila', 'Homestay'],
        'Pendidikan' => ['Sekolah', 'Buku', 'Piano', 'Kursus', 'Bimbingan belajar'],
        'Kesehatan dan olahraga' => ['Sepeda', 'Apotek', 'Kacamata', 'Lari', 'Yoga'],
        'Hobi dan hiburan' => ['Gitar', 'Mainan', 'Bioskop', 'Akuarium', 'Film'],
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
