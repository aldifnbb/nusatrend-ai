1. Pendahuluan
1.1 Latar Belakang
Usaha Mikro, Kecil, dan Menengah (UMKM) memiliki peran penting dalam perekonomian Indonesia. Namun, sebagian besar pelaku UMKM masih mengalami kesulitan dalam mengikuti perubahan tren pasar yang berlangsung sangat cepat. Informasi mengenai produk yang sedang diminati masyarakat tersebar di berbagai platform digital seperti Google Trends, media sosial, marketplace, maupun portal berita. Sayangnya, informasi tersebut masih bersifat mentah sehingga sulit dimanfaatkan secara langsung oleh pelaku UMKM.
Melalui perkembangan teknologi Generative AI, data tersebut dapat dianalisis menjadi rekomendasi bisnis yang mudah dipahami. Oleh karena itu, dikembangkan NusaTrend AI, sebuah platform berbasis web yang membantu pelaku UMKM menemukan peluang usaha melalui analisis tren secara real-time dan memberikan rekomendasi bisnis yang dapat langsung diterapkan.

1.2 Tujuan Dokumen
Dokumen Requirement Analysis ini disusun sebagai acuan dalam proses pengembangan NusaTrend AI menggunakan metode Waterfall. Seluruh kebutuhan sistem yang dijelaskan di dalam dokumen ini menjadi dasar dalam tahap desain, implementasi, pengujian, hingga deployment sehingga proses pengembangan berjalan secara terarah dan konsisten.

1.3 Tujuan Pengembangan
Pengembangan NusaTrend AI bertujuan untuk:
•	Membantu pelaku UMKM memahami tren pasar secara real-time. 
•	Mengubah data tren menjadi rekomendasi bisnis yang mudah dipahami. 
•	Membantu pelaku UMKM mengambil keputusan bisnis menggunakan Artificial Intelligence. 
•	Memberikan rekomendasi strategi pemasaran berdasarkan tren yang sedang berkembang. 
•	Mendukung transformasi digital UMKM Indonesia melalui teknologi AI. 

2. Ruang Lingkup Sistem
NusaTrend AI merupakan aplikasi berbasis web yang menyediakan layanan analisis tren pasar menggunakan Artificial Intelligence.
Versi pertama (Minimum Viable Product) akan berfokus pada:
•	Manajemen akun pengguna. 
•	Manajemen profil usaha. 
•	Analisis tren pasar. 
•	Opportunity Score. 
•	AI Business Recommendation. 
•	Campaign Generator. 
•	Dashboard Insight. 

3. Target Pengguna
Target utama pengguna sistem adalah:
•	Pelaku UMKM makanan dan minuman. 
•	Pelaku UMKM fashion. 
•	Pelaku UMKM kerajinan. 
•	Penjual online. 
•	Pemilik toko retail. 
•	Pelaku usaha rumahan. 

4. Permasalahan yang Diselesaikan
NusaTrend AI dikembangkan untuk menjawab beberapa permasalahan berikut:
Permasalahan	Solusi NusaTrend AI
Sulit mengetahui tren pasar	Menampilkan tren secara real-time
Terlambat mengikuti tren	AI memberikan rekomendasi lebih awal
Sulit menentukan produk	AI Opportunity Engine memberikan rekomendasi
Tidak memahami data tren	AI menjelaskan hasil analisis dalam bahasa yang mudah dipahami
Sulit membuat promosi	AI menghasilkan ide kampanye pemasaran

5. Gambaran Sistem
NusaTrend AI bukan sekadar platform analisis tren, melainkan sistem pendukung keputusan (Decision Support System) yang memanfaatkan Artificial Intelligence untuk mengubah data menjadi rekomendasi bisnis.
Alur kerja sistem:
Data Tren
      ↓
Analisis AI
      ↓
Opportunity Score
      ↓
Business Recommendation
      ↓
Campaign Recommendation

6. Functional Requirements
Modul 1 — Authentication
ID	Requirement
FR-001	Pengguna dapat melakukan registrasi.
FR-002	Pengguna dapat login.
FR-003	Pengguna dapat logout.
FR-004	Pengguna dapat mengubah profil akun.

Modul 2 — Business Profile
ID	Requirement
FR-005	Pengguna dapat membuat profil usaha.
FR-006	Pengguna dapat memilih kategori usaha.
FR-007	Pengguna dapat menentukan lokasi usaha.
FR-008	Pengguna dapat mengubah data usaha.

Modul 3 — Trend Intelligence
ID	Requirement
FR-009	Sistem menampilkan tren pasar secara real-time.
FR-010	Sistem menampilkan tren berdasarkan kategori usaha.
FR-011	Sistem menampilkan tren berdasarkan lokasi.
FR-012	Sistem memperbarui data tren secara berkala.

Modul 4 — AI Opportunity Engine
ID	Requirement
FR-013	AI menganalisis tren pasar.
FR-014	AI menghitung Opportunity Score.
FR-015	AI memberikan rekomendasi bisnis.
FR-016	AI menjelaskan alasan rekomendasi.

Modul 5 — Campaign Studio
ID	Requirement
FR-017	AI menghasilkan caption promosi.
FR-018	AI menghasilkan hashtag.
FR-019	AI menghasilkan ide promosi.
FR-020	Pengguna dapat menyimpan hasil kampanye.

Modul 6 — Analytics & History
ID	Requirement
FR-021	Pengguna dapat melihat riwayat rekomendasi.
FR-022	Pengguna dapat melihat Opportunity Score sebelumnya.
FR-023	Pengguna dapat melihat perkembangan tren yang diikuti.

7. Non-Functional Requirements
Kategori	Requirement
Performance	Halaman utama dimuat kurang dari 3 detik pada koneksi normal.
Security	Seluruh autentikasi menggunakan Laravel Sanctum.
Availability	Sistem dapat diakses melalui browser desktop maupun mobile.
Compatibility	Mendukung browser modern seperti Chrome, Edge, Firefox, dan Safari.
Responsive	Antarmuka menyesuaikan ukuran layar perangkat.
Scalability	Arsitektur memungkinkan penambahan modul AI di masa mendatang.
Usability	Antarmuka sederhana dan mudah digunakan oleh pelaku UMKM.

8. Modul Sistem
Sistem dibagi menjadi enam modul utama:
Modul	Deskripsi
Authentication	Mengelola akun pengguna.
Business Profile	Menyimpan informasi usaha pengguna.
Trend Intelligence	Mengumpulkan dan menampilkan data tren.
AI Opportunity Engine	Menganalisis peluang bisnis menggunakan AI.
Campaign Studio	Membuat materi promosi berdasarkan hasil analisis AI.
Analytics & History	Menyimpan riwayat analisis dan rekomendasi.

9. Batasan Sistem (Scope)
Versi pertama NusaTrend AI tidak mencakup:
•	Integrasi pembayaran. 
•	Integrasi marketplace secara langsung. 
•	Integrasi WhatsApp Business API. 
•	Manajemen stok. 
•	Manajemen transaksi penjualan. 
•	Multi-user dalam satu akun usaha. 
Fokus utama versi pertama adalah analisis tren pasar dan rekomendasi bisnis berbasis AI.

10. Teknologi yang Digunakan
Komponen	Teknologi
Frontend	React + Vite
Styling	Tailwind CSS + shadcn/ui
Backend	Laravel
Database	PostgreSQL
Authentication	Laravel Sanctum
AI	Gemini API
Deployment	Vercel + Railway
Version Control	Git & GitHub

11. Penutup
NusaTrend AI dirancang sebagai platform pendukung keputusan bisnis berbasis Artificial Intelligence yang membantu pelaku UMKM Indonesia memahami tren pasar dan mengubahnya menjadi peluang usaha. Dokumen Requirement Analysis ini menjadi acuan utama selama proses pengembangan menggunakan metode Waterfall agar setiap tahapan dilakukan secara sistematis, terdokumentasi, dan sesuai dengan tujuan awal pengembangan.
