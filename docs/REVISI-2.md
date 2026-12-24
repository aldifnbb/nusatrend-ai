# NusaTrend AI · Revisi 2

## Cara mencoba dari Git

Versi ini dibuat dari commit 1d06b7d di main. Jika kamu sudah mengunduh NusaTrend-AI-v2.bundle dan memiliki salinan Git proyek, buka PowerShell di direktori yang berisi compose.yaml. Pastikan tidak ada perubahan lokal yang belum disimpan. Perintah berikut mengambil revisi di branch baru dan tidak melakukan push ke GitHub.

~~~powershell
Set-Location "D:\Project\nusatrend-ai"
git status --short
git fetch origin main
git bundle verify "$HOME\Downloads\NusaTrend-AI-v2.bundle"
git fetch "$HOME\Downloads\NusaTrend-AI-v2.bundle" refs/heads/feat/revisi-nusatrend-v2
git switch -c feat/revisi-nusatrend-v2 FETCH_HEAD
~~~

Jika menggunakan ZIP, ekstrak ke folder terpisah dan langsung ikuti [petunjuk pembaruan Docker](../README.md#memperbarui-instalasi-lama-di-windows). ZIP tidak memuat .git, .env, dependensi terpasang, ataupun berkas database lokal. Data PostgreSQL berada di volume Docker yang terpisah. Jangan hapus volume ketika mengganti versi.

## Dashboard

Panduan penggunaan menyimpan posisi terakhir di browser untuk masing-masing akun. Pilih satu dari delapan segmen, tekan Lanjut atau kembali, lalu buka halaman yang disarankan. Panduan bisa disembunyikan dan dibuka lagi.

![Dashboard dan panduan delapan langkah](screenshots/dashboard.png)

## Profil dan pencarian

1. Buka Profil usaha, lalu tekan **Edit profil usaha**. Akun baru langsung mendapat formulir.
2. Cari **kopi**, lalu pilih **Kedai kopi dan kafe**. Kategori dan subkategori akan terisi sekaligus. Kedua dropdown juga mendukung pencarian sendiri.
3. Pilih provinsi, kabupaten/kota, kecamatan, lalu desa/kelurahan. Jika wilayah induk berubah, pilih kembali wilayah di bawahnya. Tulis jalan, nomor dan patokan di Detail alamat.
4. Tekan Simpan perubahan atau Batal. Profil yang sudah disimpan akan dibuka kembali dalam mode baca. Bila memakai profil dari versi pertama, lengkapi hierarki alamat dan subkategori sekali saat mengedit.

## Indeks popularitas

Contoh tampilan dari data aktual saat pengujian. Angka berubah sesuai pengambilan berikutnya. [Rincian sumber dan perhitungan](DATA.md) menjelaskan mengapa indeks dua sumber tidak dapat dibandingkan langsung.

![Grafik tayangan artikel per hari dan pembanding](screenshots/indeks.png)

## Peta usaha

Contoh di Kecamatan Medan Barat memakai radius 3 km. Titik hijau berasal dari tempat berpenanda kafe atau kopi. Lingkaran oranye membantu memilih lokasi untuk survei lapangan. Pilih titik pada peta atau pilih nama dari daftar. Gunakan Pusat wilayah untuk kembali ke titik awal.

![Peta usaha dan daftar tempat terdekat](screenshots/peta-usaha.png)

Peta dan titik © [OpenStreetMap contributors](https://www.openstreetmap.org/copyright). Data titik bertanggal 9 Oktober 2026. Periksa kembali keberadaan dan jam operasional tempat sebelum berkunjung. Jumlah tempat berbeda dari jumlah pembeli.

## Chat usaha

Untuk membahas suatu rekomendasi, pilih Peluang usaha, buka satu hasil lalu tekan **Bahas di chat**. Pertanyaan di menu Chat usaha umum disimpan terpisah. Percakapan tersimpan per akun hingga dihapus. NusaTrend menampilkan 30 tanya jawab terakhir per percakapan.

Tanpa kunci, Panduan lokal menanggapi topik terbatas seperti risiko, promosi, dan survei lokasi. Untuk Gemini, isi GEMINI_API_KEY pada .env di samping compose.yaml. Sesuaikan GEMINI_MODEL dengan model yang tersedia di akunmu. Jalankan ulang Docker Compose. Periksa label pada tiap jawaban untuk mengetahui metode yang dipakai. Hindari menyertakan informasi sensitif atau data pelanggan. Penggunaan layanan eksternal mengikuti kuota akun penyedia.
