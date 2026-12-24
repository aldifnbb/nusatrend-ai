# NusaTrend AI

Aplikasi untuk membantu pemilik UMKM memilih ide yang layak diuji. Pilih topik, periksa datanya, lalu lihat skor peluang, alasan, risiko, dan contoh promosi untuk usaha sendiri.

Backend menggunakan Laravel 12 dan Sanctum. Frontend menggunakan React, Vite, Tailwind CSS, komponen berbasis Radix, Lucide dan Recharts. PostgreSQL dipakai di Docker. SQLite tersedia untuk pengembangan lokal.

[Lihat revisi 2, tangkapan layar dan cara memakai Git bundle](docs/REVISI-2.md) · [Sumber data dan rumus indeks](docs/DATA.md)

## Jalankan di Windows dengan Docker Desktop

Buka PowerShell di folder yang berisi `compose.yaml`. Jalankan perintah berikut dengan Docker Desktop aktif.

```powershell
docker compose up -d --build
docker compose ps
```

Buka [http://localhost:8090](http://localhost:8090) setelah layanan web berjalan. Port ini dipilih agar tidak memakai port 8080. Proses pertama mengunduh image dan dependensi, menyiapkan tabel, membuat kunci lokal, lalu memperbarui tren aktual lewat scheduler. Web dapat dibuka sambil menunggu data masuk. Tidak ada akun bawaan.

1. Daftar dan masuk. Jika sudah punya akun, gunakan akun yang sama.
2. Cari jenis usaha, misalnya **kopi**, lalu pilih **Kedai kopi dan kafe**. Contoh urutan wilayah adalah **Sumatera Utara → Kota Medan → Medan Barat → Kesawan**. Isi detail alamat, deskripsi dan target pasar.
3. Setelah menyimpan, ikuti delapan langkah pada dashboard. Profil yang sudah disimpan dibuka dalam mode baca. Gunakan **Edit profil usaha** untuk mengubahnya.
4. Buka **Tren pasar**, pilih sumber dan topik. Lihat volume, dasar indeks serta grafik. Tekan **Ikuti** untuk menyimpan topik. Buka **Peta usaha** untuk meninjau usaha serupa dan titik survei.
5. Pilih **Analisis peluang**. Buka **Bahas di chat** untuk membicarakan hasilnya, lalu **Buat kampanye** dan salin materi dari **Studio Kampanye**. Riwayat menampilkan analisis dan kampanye sebelumnya.

## Memperbarui instalasi lama di Windows

Ekstrak arsip ke folder baru agar kapitalisasi direktori controller tetap tepat. Jalankan dari folder baru yang berisi compose.yaml. Proyek Compose tetap bernama nusatrend sehingga volume PostgreSQL dan kunci lokal dapat dipakai kembali jika nama proyek dan konteks Docker sama. Jika sebelumnya menggunakan nama proyek kustom, gunakan nama lama melalui opsi -p. Pertahankan POSTGRES_PASSWORD dan pengaturan lama yang disesuaikan di .env akar. Jangan salin folder backend, vendor atau node_modules lama. Hindari menghapus volume. Cadangkan database penting sebelum pembaruan.

~~~powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
notepad .env
docker compose up -d --build --force-recreate
docker compose ps
docker compose exec api php artisan migrate:status
~~~

Gunakan TREND_MODE=live di .env untuk menampilkan data aktual. Dua migrasi baru menambah kolom wilayah, pembanding indeks dan tabel percakapan. Migrasi berjalan otomatis saat API dimulai. Profil lama tetap dapat dibaca. Pilih ulang wilayah dan subkategori saat mengedit pertama kali. Data simulasi lama tetap tersimpan dan dipisahkan dari daftar tren aktual. Berikut perintah untuk melihat log lalu menghentikan aplikasi bila sudah selesai.

```powershell
docker compose logs --tail 60 api scheduler
docker compose down
```

Perintah terakhir menghentikan layanan. Data tetap berada di volume Docker. Jangan tambahkan `-v` jika ingin mempertahankan database dan kunci.

## Aktifkan data aktual dan Gemini

Kedua pengaturan ini independen. Data aktual dan aturan lokal aktif secara bawaan. Pengambilan tren memerlukan internet. [Sumber, rumus indeks, peta dan batasan](docs/DATA.md) menjelaskan cakupan data.

| Pengaturan | Fungsi |
| --- | --- |
| `TREND_MODE=demo` | Grafik sintetis 14 hari yang berlabel Simulasi |
| `TREND_MODE=live` | Google Trends nasional dan provinsi yang sudah memiliki profil, serta statistik harian artikel Wikipedia bahasa Indonesia |
| `GEMINI_API_KEY` kosong | Perhitungan dan saran dari aturan lokal |
| `GEMINI_API_KEY` terisi | Laravel meminta respons terstruktur dari Gemini dan memvalidasinya. Jika layanan gagal, hasil diberi label Aturan lokal atau Panduan lokal |
| `GEMINI_MODEL` | Model dapat disesuaikan dengan akses akun penyedia |
| `WEB_PORT` | Port web lokal, bawaan 8090 |

Untuk Compose, salin `.env.example` di akar proyek menjadi `.env` jika belum ada. Ubah pengaturan di sana dan jalankan `docker compose up -d`. Untuk instalasi tanpa Docker, ubah `backend/.env`. Simpan API key hanya di lingkungan backend. Jangan pernah menuliskannya di variabel `VITE_*`, kode, atau Git.

Untuk chat Gemini, isi GEMINI_API_KEY di .env akar dan sesuaikan GEMINI_MODEL dengan model generateContent yang tersedia di akun. Jalankan ulang Docker Compose. Chat umum dan setiap hasil analisis mempunyai percakapan terpisah. Riwayat disimpan per akun di PostgreSQL dan dapat dihapus dari aplikasi. Dengan kunci aktif, pertanyaan, enam tanya jawab sebelumnya, ringkasan usaha dan analisis yang dipilih dikirim ke Gemini. Hindari memasukkan rahasia ke kolom bebas. Tanpa kunci, chat menyediakan panduan berbasis kata kunci.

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
