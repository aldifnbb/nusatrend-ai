# Cara kerja NusaTrend AI

Pemilik UMKM memilih topik yang relevan, membandingkan indeksnya dari hari ke hari, lalu menyusun uji coba produk dan materi promosi. Sebuah akun mengelola satu usaha. Satu usaha dapat menyimpan banyak analisis dan setiap analisis bisa menghasilkan beberapa kampanye.

## Sumber dan pembaruan

| Sumber | Pengamatan | Batas interpretasi |
| --- | --- | --- |
| [Google Trends RSS](https://trends.google.com/trending/rss?geo=ID) | Topik pencarian yang muncul saat pengambilan. Batas bawah perkiraan volume diambil dari kolom approx_traffic | Hanya topik yang sedang tersedia. Lokasi sampai provinsi jika feed mendukungnya. Tidak tersedia rincian tingkat kota |
| [Wikimedia Pageviews](https://wikitech.wikimedia.org/wiki/Analytics/AQS/Pageviews) | Tayangan artikel oleh pembaca pada Wikipedia bahasa Indonesia, hingga 28 hari hingga kemarin menurut UTC | Bahasa artikel tidak menentukan lokasi pembaca. Artikel tertentu dapat tidak memiliki data |
| Simulasi | Nilai sintetis deterministik untuk latihan | Bukan pengukuran pasar. Hanya terlihat di daftar tren mode demo |

`config/nusatrend.php` pada backend menetapkan kategori, daftar kata kunci dan kode provinsi. Pencocokan kata utuh menentukan kategori Google. Topik tanpa kecocokan masuk ke Umum. Lima judul pertama per kategori dipakai untuk Wikimedia. Feed nasional tetap diambil jika belum ada profil usaha.

`trends:refresh` menolak baris tidak valid dan memperbarui satu observasi per kombinasi sumber, wilayah, kategori, kata kunci dan tanggal. Untuk Google, tanggal berarti hari pengambilan dalam UTC. Untuk Wikimedia, tanggal adalah hari tayangan. Nilai terakhir pada hari yang sama menggantikan nilai terdahulu. Jika sumber gagal, data yang sudah ada dipertahankan. Daftar utama menerima tanggal hari ini hingga tiga hari sebelumnya. Topik lama yang diikuti tetap bisa dibaca, tetapi perlu data baru untuk dianalisis lagi.

## Perhitungan

1. Indeks popularitas dihitung dari 100 × volume dibagi puncak pada kelompok pembanding. Google memakai pengambilan RSS pada wilayah yang sama. Wikimedia memakai jendela 28 hari untuk artikel yang sama. [Lihat contoh dan batasan](DATA.md).
2. Gemini mengestimasi kecocokan 0–100 menggunakan profil, topik dan hingga tujuh pengamatan. Tanpa respons valid, aturan lokal memberi 80 untuk kategori yang sama atau 15 untuk kategori berbeda, ditambah 15 untuk provinsi yang sama.
3. Laravel menghitung `round(0.6 × popularitas + 0.4 × kecocokan)`. Sebagai contoh, indeks 79 dan kecocokan 95 menghasilkan skor 85.
4. Antarmuka menandai skor di bawah 60 sebagai Tinjau kembali, 60–79 sebagai Layak diuji, dan 80–100 sebagai Potensi tinggi. Periksa relevansi, biaya dan ketersediaan sebelum bertindak.

Bandingkan perkembangan dalam seri yang sama. Skor ini merupakan heuristik dan belum diuji sebagai prediktor penjualan. Persaingan tidak diukur secara langsung. Bila bukti kurang, sistem dapat menampilkan Belum diketahui.

## Pemrosesan AI

Laravel mengirim nama usaha, kategori, subkategori, kota, provinsi, deskripsi, target pasar dan kisaran harga jika tersedia. Analisis juga mengirim data tren. Kampanye mengirim topik dan rekomendasi. Chat mengirim pertanyaan, enam tanya jawab terakhir dan ringkasan analisis yang dipilih. Email, kata sandi, alamat lengkap dan kontak tidak ikut dalam daftar bidang. Hindari memasukkan informasi sensitif dalam isian bebas.

Keluaran Gemini diperiksa terhadap struktur data yang diharapkan sebelum dipakai. Hasil akhir menyimpan metode, skor dan komponen skor. Log teknis hanya berisi identitas internal pemilik, jenis tugas, model, status, durasi dan waktu. Isi prompt, kunci API dan respons mentah tidak ditulis ke tabel log.
