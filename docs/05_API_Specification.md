> Rancangan awal. Gunakan [API v1](API.md) untuk bidang wajib, pagination, contoh request dan koleksi Postman.

API DESIGN
NusaTrend AI

Versi : 1.0

1. Arsitektur API
React Frontend
        │
        │ HTTP Request
        ▼
Laravel REST API
        │
        ▼
Business Logic
        │
        ▼
Gemini AI / Trend Provider
        │
        ▼
PostgreSQL

Semua request dari frontend harus melewati backend.

Frontend tidak pernah berkomunikasi langsung dengan Gemini API atau sumber data tren.

2. Standarisasi URL

Saya mengusulkan semua endpoint diawali dengan:

/api/v1/

Contohnya:

/api/v1/login
/api/v1/opportunities
/api/v1/profile

Kalau nanti ada perubahan besar, kita cukup membuat /api/v2.

3. Modul Authentication
Register
POST /api/v1/register

Body

{
  "name": "",
  "email": "",
  "password": ""
}

Response

{
  "success": true,
  "message": "Account created."
}
Login
POST /api/v1/login

Body

{
  "email": "",
  "password": ""
}

Response

{
  "token": "...",
  "user": {}
}
Logout
POST /api/v1/logout
Profile
GET /api/v1/profile
4. Business Profile API
Membuat Profil Usaha
POST /api/v1/business

Body

{
  "business_name": "",
  "category": "",
  "location": "",
  "target_market": "",
  "description": ""
}
Melihat Profil
GET /api/v1/business
Update Profil
PUT /api/v1/business
5. Opportunity API

Ini adalah endpoint utama aplikasi.

Generate Opportunity
POST /api/v1/opportunities/generate

Body

{
  "business_id": 1
}

Flow

Business

↓

Trend Provider

↓

Gemini

↓

Opportunity Engine

↓

Database

↓

Frontend

Response

{
  "score": 92,
  "competition": "Medium",
  "risk": "Low",
  "recommendation": "...",
  "forecast": "..."
}
List Opportunity
GET /api/v1/opportunities
Detail Opportunity
GET /api/v1/opportunities/{id}
6. Campaign API

Generate Campaign

POST /api/v1/campaigns/generate

Body

{
  "opportunity_id": 15
}

Response

{
  "caption": "...",
  "hashtags": [],
  "promotion": "..."
}

List Campaign

GET /api/v1/campaigns
7. Dashboard API

Dashboard nanti mengambil beberapa data sekaligus.

GET /api/v1/dashboard

Response

{
  "business": {},
  "latestOpportunity": {},
  "campaigns": [],
  "history": []
}
8. History API
GET /api/v1/history
9. AI API (Internal)

Endpoint ini tidak dipanggil langsung oleh frontend.

Hanya dipakai backend.

TrendService

↓

PromptBuilder

↓

GeminiService

↓

Formatter

Jadi React tidak pernah mengetahui prompt AI.

Ini penting untuk keamanan dan menjaga kualitas hasil AI.

10. Struktur Controller Laravel
app/Http/Controllers

AuthController

DashboardController

BusinessController

OpportunityController

CampaignController

HistoryController

Masing-masing controller memiliki satu tanggung jawab utama.

11. Service Layer

Controller akan sangat tipis.

Controller

↓

Service

↓

Repository

↓

Model

Misalnya:

OpportunityController

↓

OpportunityService

↓

GeminiService

↓

OpportunityRepository

Dengan pola ini, logika AI tidak bercampur dengan logika HTTP.

12. Struktur Route
/api/v1

│

├── auth

├── business

├── dashboard

├── opportunities

├── campaigns

└── history
13. Standar Response

Agar frontend mudah dikembangkan, semua response mengikuti format yang sama.

Success
{
  "success": true,
  "message": "",
  "data": {}
}
Error
{
  "success": false,
  "message": "",
  "errors": {}
}

Dengan standar ini, React cukup membuat satu helper untuk menangani semua response API.

14. Error Code
Code	Keterangan
200	Berhasil
201	Data berhasil dibuat
400	Permintaan tidak valid
401	Belum login
403	Tidak memiliki akses
404	Data tidak ditemukan
422	Validasi gagal
500	Kesalahan server
15. API Security

Beberapa prinsip keamanan yang akan diterapkan:

Laravel Sanctum untuk autentikasi.
Validasi request pada setiap endpoint.
Middleware auth:sanctum untuk endpoint yang memerlukan login.
Rate limiting pada endpoint AI agar tidak disalahgunakan.
API key Gemini hanya disimpan di backend melalui .env.
16. API Flow
User

↓

React

↓

REST API

↓

Laravel

↓

Gemini

↓

Laravel

↓

React

↓

Dashboard
17. Dokumentasi API

Setelah implementasi selesai, kita dapat menghasilkan dokumentasi API menggunakan:

Swagger / OpenAPI
Postman Collection

Dengan begitu, API mudah diuji maupun dikembangkan oleh anggota tim lain.
