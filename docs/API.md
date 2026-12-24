# API NusaTrend v1

Gunakan `http://localhost:8090/api/v1` untuk Docker atau `http://127.0.0.1:8000/api/v1` untuk PHP lokal. Kirim `Accept: application/json`, dan `Content-Type: application/json` untuk body JSON. Semua rute kecuali pendaftaran, login dan unduhan data titik memerlukan `Authorization: Bearer <token>`.

Respons sukses berbentuk `{ "success": true, "message": "...", "data": ... }`. Respons gagal memiliki `success: false`, `message` dan `errors`. Untuk kesalahan validasi, `errors` berisi pesan per bidang. Kode umum adalah 200, 201, 401, 404, 422 dan 429.

| Metode | Rute | Input atau hasil |
| --- | --- | --- |
| POST | `/register` | name, email, password minimal 8 karakter dan password_confirmation |
| POST | `/login` | email dan password. Ambil data.token dan data.user. Login membatalkan token lama |
| POST | `/logout` | Mencabut semua token akun |
| GET, PUT | `/profile` | Membaca atau mengubah name dan email |
| GET, POST, PUT | `/business` | Membaca, membuat atau memperbarui profil. POST dan PUT memerlukan semua bidang wajib |
| GET | `/dashboard` | business, options, latestOpportunity, campaigns, history dan trends |
| GET | `/trends` | Filter opsional category, source, region dan followed=1. Mengirim topik terbaru per sumber dan wilayah |
| GET | `/trends/{id}` | trend dan series, hingga 30 observasi harian |
| PUT, DELETE | `/trends/{id}/follow` | Mengikuti atau berhenti mengikuti seri |
| POST | `/opportunities/generate` | business_id milik pengguna dan insight_id opsional. Tanpa insight_id, ambil topik peringkat teratas |
| GET | `/opportunities` | Daftar hasil analisis akun |
| GET | `/opportunities/{id}` | Skor, alasan, risiko, persaingan, rekomendasi, prospek dan sumber |
| POST | `/campaigns/generate` | opportunity_id milik akun. Hasil tersimpan otomatis |
| GET | `/campaigns` | Materi promosi beserta analisis yang dirujuk |
| GET | /areas dan /areas/{parent} | Daftar provinsi atau anak langsung dari kode seperti 12, 12.71 dan 12.71.05 |
| GET | /map | radius 1/2/3/5 km, scope sub atau category. lat dan lng opsional berpasangan. Maksimal 60 permintaan per menit |
| GET | /map/dataset | Arsip publik data tempat berlisensi ODbL |
| GET | /chat | 30 tanya jawab terakhir. Parameter opportunity_id opsional memilih sesi analisis milik pengguna |
| POST | /chat | message 1–1000 karakter. opportunity_id opsional. Maksimal 12 permintaan per menit |
| DELETE | /chat | Hapus seluruh pesan dalam sesi umum atau sesi opportunity_id yang dipilih milik akun sendiri |
| GET | `/history` | Riwayat pembuatan analisis dan kampanye |

Daftar peluang, kampanye dan riwayat menerima `?page=1` dengan 20 item per halaman. Baca `data.data` untuk daftar dan `data.next_page_url` untuk ketersediaan halaman selanjutnya. Pengguna lain tidak dapat mengakses detail milik akun tersebut. Batas gabungan pembuatan analisis dan kampanye adalah delapan permintaan per menit per akun.

## Profil usaha minimal

```json
{
  "business_name": "Kopi Toba",
  "category": "Kuliner",
  "area_code": "12.71.05.1001",
  "sub_category": "Kedai kopi dan kafe",
  "address": "Jalan Contoh 1",
  "business_scale": "micro",
  "description": "Kedai kopi dan minuman teh",
  "target_market": "Mahasiswa"
}
```

Untuk formulir baru, gunakan area_code dari desa dan pasangan kategori dari data.options.industries. Nama wilayah ditentukan server. Integrasi lama yang belum menyimpan area_code masih dapat mengirim province dan city. Skala usaha menerima `micro`, `small` atau `medium`. Daftar kategori dan provinsi ada di `data.options` pada dashboard. Rute lama `/api/register`, `/api/login`, `/api/logout`, `/api/me` dan `/api/business-profile` tetap tersedia.

## Uji alur menggunakan Postman

Impor [koleksi](NusaTrend.postman_collection.json). Sesuaikan base_url dengan lingkungan lokal dan gunakan data uji. Jalankan permintaan berurutan. Koleksi membuat email uji unik saat registrasi, menyimpan token dan ID di variabel koleksi, lalu menghapus token saat logout. Jangan bagikan ekspor yang masih memuat token aktif.
