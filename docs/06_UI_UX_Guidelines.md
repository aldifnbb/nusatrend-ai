UI/UX Design
NusaTrend AI

Versi Dokumen: 1.0

1. Design Philosophy

NusaTrend AI dirancang dengan prinsip Simple, Insightful, Actionable.

Simple: Antarmuka mudah dipahami oleh pengguna non-teknis.
Insightful: Menampilkan informasi yang benar-benar penting.
Actionable: Setiap insight diikuti dengan tindakan yang dapat dilakukan.
2. Target Pengguna

Sebagian besar pengguna adalah pelaku UMKM yang:

Tidak memiliki latar belakang teknologi.
Mengakses aplikasi melalui laptop atau ponsel.
Membutuhkan informasi yang cepat dan mudah dipahami.

Karena itu, desain harus sederhana dan tidak membingungkan.

3. Identitas Visual
Warna

Saya mengusulkan kombinasi berikut:

Fungsi	Warna
Primary	Emerald (#10B981)
Secondary	Indigo (#4F46E5)
Success	Green
Warning	Orange
Danger	Red
Background	White / Slate-50
Text	Slate-800

Alasannya:

Hijau identik dengan pertumbuhan dan bisnis.
Indigo memberi kesan modern dan berbasis teknologi.
Kombinasi ini juga nyaman digunakan dalam mode terang maupun gelap.
Font

Menggunakan Poppins.

Karena:

Modern.
Bersih.
Mudah dibaca.
Sangat cocok untuk dashboard.
Icon

Menggunakan Lucide React.

Karena:

Konsisten.
Ringan.
Mendukung React dengan baik.
4. Layout Sistem

Seluruh aplikasi menggunakan layout yang sama.

+------------------------------------------------------+
| Navbar                                                |
+----------------+--------------------------------------+
| Sidebar        |                                      |
|                |             Main Content             |
| Dashboard      |                                      |
| Opportunity    |                                      |
| Campaign       |                                      |
| History        |                                      |
| Profile        |                                      |
|                |                                      |
+----------------+--------------------------------------+

Dengan layout ini, pengguna selalu tahu posisi mereka di dalam aplikasi.

5. Daftar Halaman

Saya membagi aplikasi menjadi delapan halaman utama.

Halaman	Tujuan
Landing	Memperkenalkan aplikasi
Login	Masuk ke sistem
Register	Membuat akun
Dashboard	Ringkasan peluang
Business Profile	Mengelola data usaha
Opportunity	Melihat hasil analisis AI
Campaign Studio	Membuat konten promosi
History	Riwayat analisis
6. User Journey
Landing
     ↓
Register
     ↓
Login
     ↓
Business Profile
     ↓
Dashboard
     ↓
Generate Opportunity
     ↓
Campaign
     ↓
History

Perjalanan pengguna dibuat sesederhana mungkin agar tidak ada langkah yang membingungkan.

7. Dashboard (Halaman Utama)

Dashboard adalah inti dari aplikasi.

Saya mengusulkan susunan seperti berikut:

----------------------------------------------------------

Halo, Aldi 👋

Selamat datang kembali.

----------------------------------------------------------

[ Opportunity Score ]

92 / 100

Peluang Sangat Tinggi

----------------------------------------------------------

🔥 Trend Hari Ini

• Matcha Latte
• Croffle
• Rice Bowl

----------------------------------------------------------

📈 Insight AI

Permintaan Matcha meningkat di wilayah Sumatera Utara.
Disarankan menambah variasi menu Matcha.

----------------------------------------------------------

[ Analisis Peluang Baru ]

----------------------------------------------------------

Perhatikan bahwa pengguna langsung mendapatkan jawaban atas tiga pertanyaan:

Apa yang sedang tren?
Seberapa besar peluangnya?
Apa yang harus dilakukan?
8. Business Profile

Form sederhana:

Nama usaha
Kategori
Lokasi
Target pasar
Deskripsi singkat

Data ini menjadi konteks utama bagi AI saat melakukan analisis.

9. Opportunity Page

Halaman ini berisi hasil analisis AI.

Contoh:

Opportunity Score

92

★★★★★

Risiko

Rendah

Kompetitor

Sedang

Forecast

Permintaan diperkirakan meningkat selama 2 minggu.

Rekomendasi

Tambahkan menu Matcha Latte ukuran Large.

[ Generate Campaign ]
10. Campaign Studio

Hasil yang ditampilkan:

Caption

...

Hashtag

#Matcha
#Kuliner
#Cafe

Ide Promo

Diskon 20% setiap hari Senin.

Pengguna juga dapat menyalin hasil dengan satu klik.

11. History

Riwayat semua analisis.

Contoh:

Tanggal	Opportunity	Score
1 Juli	Matcha	92
28 Juni	Thai Tea	81
12. Komponen yang Digunakan

Komponen yang akan dipakai berulang:

Navbar
Sidebar
Card
Button
Input
Modal
Toast Notification
Loading Skeleton
Empty State
Chart
AI Insight Card

Ini membuat tampilan konsisten dan memudahkan pemeliharaan.

13. Responsif

Aplikasi harus mendukung:

Desktop
Tablet
Mobile

Pada perangkat mobile, sidebar akan berubah menjadi menu hamburger.

14. Aksesibilitas

Beberapa prinsip yang diterapkan:

Kontras warna yang baik.
Ukuran font minimal 16px.
Fokus keyboard yang jelas.
Ikon selalu disertai teks jika diperlukan.
Tombol memiliki area klik yang nyaman.
15. Empty State

Jika belum ada analisis:

Belum ada analisis peluang.

Klik tombol di bawah untuk memulai analisis pertama Anda.

[ Analisis Sekarang ]

Ini lebih ramah daripada halaman kosong.

16. Loading State

Saat AI bekerja:

AI sedang menganalisis peluang bisnis Anda...

Mohon tunggu beberapa saat.

Ditampilkan bersama progress indicator atau skeleton.

17. Design System

Agar konsisten, kita menetapkan aturan berikut:

Elemen	Aturan
Border Radius	12 px
Card Padding	24 px
Button Height	44 px
Grid	12 Column
Shadow	Soft Shadow
Animation	200–300 ms

Dengan design system ini, seluruh halaman akan memiliki tampilan yang seragam.