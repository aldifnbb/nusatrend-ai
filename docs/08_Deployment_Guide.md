# Menjalankan dan menerbitkan NusaTrend AI

## Lokal

Ikuti [README](../README.md). Compose menyediakan PostgreSQL, Laravel Apache, scheduler dan Nginx dengan hasil build React. Hanya port web yang diteruskan ke komputer lokal. Compose membuat kunci aplikasi lokal sekali di volume app_state. Kata sandi database bawaan hanya untuk pengembangan lokal.

Jika port 8090 dipakai, ubah WEB_PORT di .env akar proyek lalu jalankan `docker compose up -d`. Periksa `docker compose logs --tail 60 api scheduler` jika layanan gagal. Mode aktual membutuhkan akses jaringan dan dapat membuat startup pertama lebih lama.

## Backend Railway dan PostgreSQL

1. Sediakan PostgreSQL terkelola dengan kredensial khusus. Gunakan basis data produksi terpisah dari pengujian. Cadangkan basis data sebelum migrasi.
2. Buat layanan dari direktori `backend` menggunakan Dockerfile di dalamnya. Arahkan domain layanan ke port 80 dan gunakan `/up` untuk pemeriksaan kesehatan.
3. Simpan variabel privat berikut di layanan. Buat APP_KEY sekali menggunakan `php artisan key:generate --show` di lingkungan lokal dan pertahankan nilainya untuk deployment berikutnya. Jangan mempublikasikan nilainya.
4. Proses web menjalankan migrasi sebelum Apache aktif. Dalam mode live, scheduler menjalankan impor awal saat dimulai. Jika menjalankan beberapa replika, pindahkan migrasi dan impor ke langkah pra-deploy tunggal terlebih dahulu.
5. Buat satu layanan worker dengan image dan variabel yang sama. Gunakan perintah `php artisan schedule:work` setelah migrasi selesai. Hindari dua scheduler pada database yang sama.

| Variabel | Isi |
| --- | --- |
| APP_ENV, APP_DEBUG | production dan false |
| APP_URL, FRONTEND_URL | URL HTTPS API dan origin HTTPS frontend lengkap tanpa garis miring akhir |
| APP_KEY | Kunci aplikasi rahasia yang stabil |
| DB_CONNECTION | pgsql |
| DB_URL | URI PostgreSQL dari layanan database. Alternatifnya isi DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME dan DB_PASSWORD |
| DB_SSLMODE | Sesuaikan dengan konfigurasi TLS penyedia. Gunakan verifikasi sertifikat bila tersedia |
| LOG_CHANNEL | stderr |
| TREND_MODE | live untuk data aktual |
| GEMINI_API_KEY, GEMINI_MODEL | Kunci privat backend dan model Gemini yang tersedia di akun |
| SANCTUM_EXPIRATION | Umur token dalam menit, bawaan 1440 |

## Frontend Vercel

1. Pilih `frontend` sebagai direktori proyek dengan Node.js 24, perintah instalasi `npm ci`, build `npm run build` dan direktori keluaran `dist`.
2. Atur `VITE_API_URL` ke URL HTTPS layanan Laravel dengan akhiran `/api/v1`. Jangan menaruh kredensial pada variabel Vite.
3. Setelah mendapatkan URL frontend, cocokkan FRONTEND_URL di backend. Untuk beberapa origin pisahkan dengan koma. Build ulang setiap kali nilai Vite berubah.
4. Uji pemuatan langsung `/app/tren`, buat akun uji, cek data terkini, buat satu analisis serta satu kampanye, lalu keluar. Pastikan status Gemini benar-benar tercatat jika fitur itu diaktifkan.

## Operasional

Pantau hasil `php artisan trends:refresh` dan biaya pemanggilan model. Sumber RSS dapat berubah atau kosong. Audit hak penggunaan sumber sebelum membuka layanan komersial. Batasi akses database dan rahasia, rotasi kunci jika bocor, dan sepakati masa penyimpanan data. Jika rilis gagal, pulihkan image yang kompatibel dan gunakan cadangan database jika diperlukan. Jangan menjalankan migrate:fresh di produksi.
