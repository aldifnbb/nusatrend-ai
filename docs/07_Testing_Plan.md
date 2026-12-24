# Pengujian NusaTrend AI

## Lingkungan pengujian

Gunakan database uji terpisah. Tes Laravel menggunakan RefreshDatabase yang dapat membuat ulang tabel. Jangan arahkan variabel DB ke data usaha asli. Konfigurasi bawaan PHPUnit menggunakan SQLite dalam memori. Respons Gemini diganti dengan fixture sukses, data tidak valid dan status gagal. Tidak ada kunci produksi yang diperlukan.

Dari direktori backend yang sudah disiapkan, jalankan perintah berikut.

```powershell
php artisan config:clear
php artisan test
php artisan route:list --except-vendor
php artisan schedule:list
composer audit
```

Untuk PostgreSQL, sediakan database kosong khusus pengujian lalu ekspor DB_CONNECTION=pgsql, DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD dan DB_DATABASE pada terminal khusus sebelum menjalankan `php artisan test`. Tutup terminal tersebut setelah selesai.

## Browser

Gunakan database pengembangan yang bisa menerima dua akun percobaan. Atur mode demo, kosongkan API key dan jalankan `php artisan trends:refresh`. Nyalakan server backend lokal pada 127.0.0.1 port 8000. Hentikan server Vite manual karena Playwright menjalankannya sendiri di port 5173.

Dari direktori frontend jalankan perintah berikut.

```powershell
npm ci
npm run lint
npm run build
npx playwright install chromium
npm run test:e2e
```

Jika browser sudah terpasang, variabel lingkungan CHROMIUM_PATH dapat menunjuk langsung ke executable. Tes memeriksa lebar 1440 dan 390 piksel, pendaftaran, login, profil, filter, mengikuti topik, grafik, analisis, kampanye, clipboard, riwayat, muat ulang dan logout. Tes gagal jika ada kesalahan JavaScript yang tidak tertangani atau halaman melebar melewati viewport.

## Pemeriksaan sebelum rilis

| Kasus | Hasil yang diharapkan |
| --- | --- |
| Login salah dan token yang dicabut | Akses data privat ditolak |
| Profil usaha kedua | Validasi menolak duplikasi |
| ID analisis milik pengguna lain | Detail dan pembuatan kampanye ditolak |
| Pembaruan sumber berulang | Satu observasi per hari dan seri |
| Salah satu sumber tidak tersedia | Data lama terjaga, data kedaluwarsa tidak dapat dianalisis |
| AI tidak menjawab atau format tidak valid | Label Aturan lokal dan status kegagalan di ai_logs |
| Klik Diikuti setelah berganti hari | Seri tetap ada dengan observasi terbarunya |
| Uji integrasi Gemini asli | Periksa metode Gemini pada hasil analisis dan kampanye, serta status ok dengan kunci sah |
| Jaringan produksi | Ukur target halaman utama di bawah tiga detik dan uji Safari, Firefox, Edge serta perangkat nyata |

Pengujian integrasi nyata dan penilaian kualitas rekomendasi perlu dilakukan dengan izin pemilik data sebelum dipakai untuk keputusan bisnis.

## Hasil pemeriksaan revisi 2 pada 24 Desember 2026

| Pemeriksaan | Hasil |
| --- | --- |
| Laravel dengan SQLite serta PostgreSQL 17 | Masing-masing 21 tes lulus dengan 192 pemeriksaan. Cakupan mencakup hierarki alamat, peta, izin per akun, pembanding indeks dan respons Gemini tiruan |
| Pembaruan PostgreSQL | Dua migrasi baru diterapkan pada salinan skema versi pertama berisi akun dan profil uji. Nama usaha, wilayah dan volume pengamatan lama tetap terbaca. Semua 20 permintaan koleksi Postman berhasil |
| Frontend | ESLint dan build Vite berhasil. Alur Playwright di Chromium diuji pada 1440 × 960 dan 390 × 844. Pengujian mencakup login, profil, pembatalan edit, peta, chat, tren, analisis, kampanye dan logout |
| Data aktual | Pada pengambilan terpisah tersedia 10 topik Google nasional dan 1.457 pengamatan harian Wikimedia. Jumlah ini dapat berubah atau kosong. Tidak ada angka pengujian yang ditanam sebagai data aktual |
| Peta | Browser memuat peta jalan, titik, dan daftar tempat di Medan Barat. Uji terpisah memblokir gambar jalan untuk memeriksa batas kecamatan cadangan |
| Penyiapan | Autoload Composer, cache rute, migrasi, 3.920 observasi simulasi untuk empat wilayah uji dan build produksi berhasil |
| Docker | Konfigurasi Compose dan sintaks entrypoint diperiksa. Daemon Docker tidak tersedia untuk menjalankan container di lingkungan ini |
| Gemini | Validasi respons, isolasi riwayat, dan pemulihan saat layanan gagal diuji dengan respons tiruan. Pengujian berkunci memerlukan akses akun penyedia |
