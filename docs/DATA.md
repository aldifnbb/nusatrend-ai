# Sumber data dan cara membaca angka

## Indeks popularitas

Instalasi Docker baru memakai **live**. Gunakan menu Tren pasar dan pilih satu sumber. Setiap topik menampilkan tanggal observasi, volume, nilai pembanding, banyaknya pengamatan, dan waktu impor. Kode pengolah berada dalam [TrendImporter.php](../backend/app/Services/Trend/TrendImporter.php). Nilai dihitung NusaTrend, dibulatkan ke bilangan bulat, dan hanya menggambarkan perhatian pada topik.

| Sumber | Angka yang dipakai | Nilai 100 |
| --- | --- | --- |
| [Google Trends RSS Indonesia](https://trends.google.com/trending/rss?geo=ID) | Batas bawah taksiran pencarian yang tertulis di kolom approx_traffic | Topik dengan volume terbesar di wilayah dan pengambilan RSS yang sama |
| [Wikimedia Pageviews](https://wikitech.wikimedia.org/wiki/Analytics/AQS/Pageviews) | Tayangan artikel Wikipedia bahasa Indonesia per hari UTC dari semua jenis akses dengan agen user | Puncak harian artikel yang sama selama 28 hari termasuk hari pengamatan |
| Simulasi | Angka sintetis untuk latihan ketika administrator mengatur TREND_MODE=demo | Tidak memiliki volume nyata |

Rumusnya adalah **100 × volume ÷ volume pembanding**. Contoh, topik Google dengan 500+ pencarian dan pembanding 2.000+ memperoleh 25. Angka asli tetap perkiraan. Ketika semua tayangan nol, indeks juga nol. Jika hanya ada satu pengamatan positif, indeks 100 kurang informatif dan antarmuka menampilkan peringatan. Perhatikan volume sebelum menyimpulkan minat meningkat. Pembanding Google bisa berubah pada pengambilan berikut dan indeks antar sumber tidak setara.

Pekerja terjadwal mengambil feed nasional serta provinsi yang memiliki profil setiap 15 menit. Provinsi tanpa feed valid bisa kosong. Layanan mengambil hingga 55 hari data Wikimedia untuk menghitung 28 hari terakhir tanpa melihat hari mendatang. Artikel dipilih dari lima istilah awal setiap kategori di [konfigurasi](../backend/config/nusatrend.php). Pengambilan lengkap berjalan saat scheduler dimulai dan setiap 08.05 WIB. Topik dari tiga hari terakhir dan hari ini tampil di daftar utama. Riwayat yang diikuti tetap bisa dilihat. Jika internet gagal, aplikasi mempertahankan hasil sebelumnya tanpa menyisipkan simulasi. Skor versi awal yang dihitung dengan logaritma ditandai terpisah di riwayat dan tidak disambung ke grafik baru.

## Wilayah usaha

Dropdown menggunakan data lokal dari [wilayah](https://github.com/cahyadsn/wilayah/tree/de2d06da1d965cf78c4e47d3e6df801b0262c1f6) dan [wilayah_boundaries](https://github.com/cahyadsn/wilayah_boundaries/tree/2c0d8c791af7ca55ee06d17b8f34813e8e6bf1b1). Kedua salinan lisensi tersedia di [direktori referensi](../backend/resources/reference/areas/). Terdapat 38 provinsi, 514 kabupaten/kota, 7.285 kecamatan dan 83.762 desa/kelurahan dalam versi ini. Nama dapat berubah setelah pemekaran. Kode desa menentukan ketiga induknya. Server memvalidasi dan mengisi ulang nama wilayah dari kode itu. Detail jalan dan patokan tetap berupa teks bebas.

## Peta usaha dan area survei

Data tempat **© [OpenStreetMap contributors](https://www.openstreetmap.org/copyright)** melalui [HOT/HDX](https://data.humdata.org/dataset/hotosm_idn_points_of_interest), salinan 9 Oktober 2026. Basis data turunan dirilis kembali dengan [ODbL 1.0](https://opendatacommons.org/licenses/odbl/1-0/). Sumber dan lisensi juga ada di [OSM.txt](../backend/resources/reference/places/OSM.txt). Unduh seluruh data turunan di [arsip](../backend/resources/reference/places/points.ndjson.gz) atau lewat GET /api/v1/map/dataset. Berkas tidak berisi profil NusaTrend. Dekompresi semua anggota gzip untuk membaca satu larik JSON per baris, berurutan ID OSM, lintang, bujur, jenis, nama.

- Peta dimulai di sekitar pusat kecamatan. Jika profil lama belum punya kode desa, sistem mencari kabupaten/kota yang cocok dan tidak ambigu. Pilihan pusat di peta bersifat sementara. Tidak ada pelacakan GPS otomatis.
- 156.531 titik tempat berasal dari fitur berbentuk Point dengan atribut shop, amenity atau tourism. Peta tidak mencakup seluruh badan usaha atau bangunan yang hanya dipetakan sebagai poligon. Kecocokan mengikuti [pemetaan subkategori](../backend/config/industries.php). Misalnya kedai kopi memakai penanda cafe atau coffee. Produk, jam buka, dan keberadaan terkini tetap perlu diperiksa.
- Pencarian radius 1, 2, 3 atau 5 km memakai jarak garis lurus pendek dengan pendekatan equirectangular. Hingga 200 titik yang paling dekat ditampilkan. Titik hijau dapat dipilih untuk membuka identitas sumber.
- Kandidat oranye berasal dari pasar, pusat belanja, toko swalayan, terminal, kampus, objek wisata, atau pujasera. Sistem menghitung tempat lain dalam 350 meter dari tiap kandidat. Minimal dua tempat lain diperlukan. Titik diurutkan dari jumlah terbanyak, lalu yang terdekat. Ambil maksimal empat pusat yang jaraknya lebih dari 350 meter satu sama lain.
- **Angka sekitar adalah jumlah tempat yang dipetakan.** Data ini tidak mengukur jumlah pengunjung, transaksi, daya beli, atau jam ramai. Wilayah yang aktif dipetakan bisa tampak lebih padat. Survei lapangan diperlukan untuk menilai pembeli.
- Leaflet meminta peta jalan dari [OpenStreetMap](https://operations.osmfoundation.org/policies/tiles/) untuk area yang dilihat. Penyedia dapat melihat alamat IP dan area peta, tanpa teks alamat usaha. Garis luar kecamatan yang disederhanakan dan nama kecamatan dari wilayah_boundaries dimuat dari data lokal di sekitar pusat pencarian. Lapisan ini tetap terlihat ketika gambar jalan belum termuat. Garis tersebut hanya untuk orientasi, tanpa rincian batas bagian dalam wilayah. Sebelum penggunaan berskala besar, pilih penyedia peta yang sesuai dengan kebutuhan trafik.

## Menyusun ulang referensi

Gunakan Python 3.10+ dan siapkan satu folder sumber terpisah dari repositori. Ambil berkas pada revisi yang ditautkan di atas.

| Isi folder sumber | Berkas asal |
| --- | --- |
| wilayah.sql | wilayah/db/wilayah.sql |
| geo.sql | wilayah/db/wilayah_level_1_2.sql |
| kec/XX.sql | wilayah_boundaries/db/kec/wilayah_boundaries_kec_XX.sql, per kode provinsi |
| poi.zip | [Ekspor GeoJSON Indonesia](https://production-raw-data-api.s3.amazonaws.com/ISO3/IDN/points_of_interest/hotosm_idn_points_of_interest_osm_geojson.zip) |

Jalankan dari akar repositori dengan mengganti lokasi folder sumber.

~~~powershell
python scripts/build_reference.py "D:\Data\referensi-nusatrend"
~~~

Berkas sumber HOT dapat berganti versi. SHA-256 arsip yang dipakai dalam rilis ini adalah 81a2bf17513533474882121b173e3286b892c5bcb81cbfa936a09f08e8110edb. Jika memperbarui referensi, cek struktur kolom, lisensi, jumlah wilayah, cakupan tempat, dan tanggal salinan di layanan peta. Uji kembali sebelum merilis indeks dan arsip baru bersama-sama.
