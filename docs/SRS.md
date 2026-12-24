# Keterlacakan kebutuhan MVP

Gunakan [dokumen kebutuhan](02_Requirement_Analysis.md) untuk tujuan awal. Tabel ini merujuk ke perilaku aplikasi.

| ID | Perilaku yang tersedia | Pemeriksaan |
| --- | --- | --- |
| FR-001–004 | Daftar, masuk, keluar, ubah nama dan email | Sanctum, rute lama dan uji browser |
| FR-005–008 | Satu profil usaha, kategori, lokasi, perubahan profil | Validasi Laravel serta batas unik pengguna |
| FR-009–012 | Feed Google Trends, data harian Wikimedia, penyaring kategori dan wilayah, penjadwalan | Uji impor, kegagalan sumber dan filter. Pembaruan berkala hingga 15 menit untuk Google, tanpa streaming langsung |
| FR-013–016 | Gemini memberi kecocokan, alasan, risiko, rekomendasi dan prospek. Laravel menghitung skor akhir | Uji kontrak Gemini tiruan, aturan lokal dan perhitungan. Panggilan berbayar perlu kunci sendiri |
| FR-017–020 | Caption, tagar, ide promo, konsep poster, simpan otomatis dan salin | Kampanye per analisis serta clipboard di Chromium |
| FR-021–023 | Riwayat per akun, skor saat analisis dan grafik topik yang diikuti | Uji isolasi akun, seri lintas hari dan riwayat |

## Kriteria nonfungsional

Batas akses menggunakan Sanctum. Frontend memakai pemuatan modul per halaman dan font lokal. Uji browser mencakup ukuran desktop dan ponsel. Target pemuatan di bawah tiga detik pada jaringan pengguna, kompatibilitas lintas browser dan ketahanan beban produksi perlu diukur pada deployment tujuan.
