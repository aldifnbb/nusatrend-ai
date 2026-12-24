# NusaTrend AI

Aplikasi untuk membantu pemilik UMKM memilih ide yang layak diuji. Pilih topik, periksa datanya, lalu lihat skor peluang, alasan, risiko, dan contoh promosi untuk usaha sendiri.

Backend menggunakan Laravel 12 dan Sanctum. Frontend menggunakan React, Vite, Tailwind CSS, komponen berbasis Radix, Lucide dan Recharts. PostgreSQL dipakai di Docker. SQLite tersedia untuk pengembangan lokal.

## Jalankan di Windows dengan Docker Desktop

Buka PowerShell di folder yang berisi `compose.yaml`. Jalankan perintah berikut dengan Docker Desktop aktif.

```powershell
docker compose up -d --build
docker compose ps
```

Buka [http://localhost:8090](http://localhost:8090) setelah layanan web berjalan. Port ini dipilih agar tidak memakai port 8080. Proses pertama mengunduh image dan dependensi, menyiapkan tabel, membuat kunci lokal, lalu mengisi data simulasi. Tidak ada akun bawaan.

1. Pilih **Mulai gratis**, buat akun, lalu masuk.
2. Isi profil usaha. Untuk uji cepat pilih **Kuliner**, **Sumatera Utara**, dan kota **Medan**.
3. Buka **Tren pasar**. Saring wilayah, pilih **Matcha**, lalu klik **Ikuti** untuk memantau grafik.
4. Pilih **Analisis peluang**. Baca alasan, cek risiko, lalu klik **Buat kampanye**.
5. Salin caption dan tagar dari **Studio Kampanye**. Analisis tersimpan di **Peluang usaha** dan **Riwayat**.

```powershell
docker compose logs --tail 60 api scheduler
docker compose down
```

Perintah terakhir menghentikan layanan. Data tetap berada di volume Docker. Jangan tambahkan `-v` jika ingin mempertahankan database dan kunci.

## Aktifkan data aktual dan Gemini

Kedua pengaturan ini independen. Simulasi dan aturan lokal aktif secara bawaan agar aplikasi bisa dicoba tanpa akun penyedia layanan.

| Pengaturan | Fungsi |
| --- | --- |
| `TREND_MODE=demo` | Grafik sintetis 14 hari yang berlabel Simulasi |
| `TREND_MODE=live` | Google Trends nasional dan provinsi yang sudah memiliki profil, serta statistik harian artikel Wikipedia bahasa Indonesia |
| `GEMINI_API_KEY` kosong | Perhitungan dan saran dari aturan lokal |
| `GEMINI_API_KEY` terisi | Laravel meminta respons terstruktur dari Gemini dan memvalidasinya. Jika layanan gagal, hasil diberi label Aturan lokal |
| `GEMINI_MODEL` | Model dapat disesuaikan dengan akses akun penyedia |
| `WEB_PORT` | Port web lokal, bawaan 8090 |

Untuk Compose, salin `.env.example` di akar proyek menjadi `.env` jika belum ada. Ubah pengaturan di sana dan jalankan `docker compose up -d`. Untuk instalasi tanpa Docker, ubah `backend/.env`. Simpan API key hanya di lingkungan backend. Jangan pernah menuliskannya di variabel `VITE_*`, kode, atau Git.

Setelah membuat profil, perbarui data wilayah secara manual dengan `docker compose exec api php artisan trends:refresh` atau tunggu jadwal. Pembaruan tren Google berjalan setiap 15 menit dalam mode aktual. Pembaruan lengkap dijadwalkan pukul 08.05 WIB. Tanggal suatu topik bisa lebih lama jika sumber belum memiliki data baru.

## Jalankan tanpa Docker

Gunakan PHP 8.2 atau lebih baru dengan Composer 2, ekstensi Laravel, SimpleXML, PDO SQLite atau PostgreSQL, serta Node.js 24. Contoh ini memakai SQLite lokal. Jalankan dari akar proyek.

```powershell
Set-Location backend
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (Select-String -Path .env -Pattern '^APP_KEY=$' -Quiet) { php artisan key:generate }
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan migrate
php artisan trends:refresh
php artisan serve --host=127.0.0.1 --port=8000
```

Di terminal kedua dari akar proyek, jalankan frontend.

```powershell
Set-Location frontend
npm ci
npm run dev
```

Buka [http://localhost:5173](http://localhost:5173). Vite meneruskan `/api` ke backend. Untuk pembaruan otomatis jalankan `php artisan schedule:work` dari folder `backend` di terminal lain.

## Menafsirkan hasil

Skor 0–100 memakai 60% indeks popularitas dan 40% kecocokan usaha. Ini panduan awal untuk menguji ide. Volume pencarian dan minat baca tidak mengukur penjualan. Skor, prospek, dan risiko belum dikalibrasi dengan transaksi UMKM. Tinjau materi sebelum dipublikasikan. Aplikasi tidak menerbitkan promosi secara otomatis.

## Dokumentasi

- [Cara kerja dan keterbatasan](docs/01_Project_Overview.md)
- [Pemetaan 23 kebutuhan](docs/SRS.md) dan [kebutuhan awal](docs/02_Requirement_Analysis.md)
- [Desain sistem](docs/03_System_Design.md) dan [database](docs/04_Database_Design.md)
- [Kontrak API yang diimplementasikan](docs/API.md) dan [koleksi Postman](docs/NusaTrend.postman_collection.json)
- [Rute antarmuka](docs/UI-UX.md) dan [panduan desain](docs/06_UI_UX_Guidelines.md)
- [Pengujian](docs/07_Testing_Plan.md) dan [deployment](docs/08_Deployment_Guide.md)
- [Catatan perubahan](docs/CHANGELOG.md) dan [pengembangan berikutnya](docs/Roadmap.md)
