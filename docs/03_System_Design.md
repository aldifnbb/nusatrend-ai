> Rancangan awal. Implementasi, jadwal pengambilan data dan batas interpretasi dijelaskan di [ringkasan proyek](01_Project_Overview.md).

3.1 System Architecture

Saya membayangkan arsitektur seperti berikut.

                User
                  │
                  ▼
        React Frontend (Vite)
                  │
            REST API
                  │
                  ▼
        Laravel Backend
                  │
 ┌────────┬──────────┬─────────┐
 │        │          │         │
 ▼        ▼          ▼         ▼
PostgreSQL Gemini API Trend API Storage

Artinya:

Frontend hanya menangani tampilan.

Backend menangani seluruh logika bisnis.

AI tidak pernah dipanggil langsung dari React.

Kenapa begitu?

Misalnya kalau React langsung mengakses Gemini

React

↓

Gemini

API Key akan bocor.

Jadi

React

↓

Laravel

↓

Gemini

lebih aman.

3.2 Module Design

Saya ingin modulnya seperti ini.

Authentication

↓

Business Profile

↓

Trend Intelligence

↓

Opportunity Engine

↓

Campaign Studio

↓

Analytics

Setiap modul berdiri sendiri.

Authentication

Tugasnya

Login
Register
Logout
Profile
Business Profile

Menyimpan

Nama usaha

Kategori

Lokasi

Target Market

Deskripsi
Trend Intelligence

Mengambil data

Misalnya

Google Trends

News

Marketplace

Social Media
Opportunity Engine

Ini jantung aplikasi.

Input

Trend

+

Business Profile

+

Location

Output

Opportunity Score

Business Recommendation

Risk

Forecast
Campaign Studio

Input

Recommendation

Output

Caption

Hashtag

Poster Idea

Promotion Idea
Analytics

Menyimpan

History

Trend

Campaign

Opportunity
3.3 Data Flow

Saya ingin alurnya sangat sederhana.

User Login

↓

Dashboard

↓

Business Profile

↓

Trend API

↓

Laravel

↓

Gemini

↓

Recommendation

↓

Database

↓

Dashboard
3.4 User Flow

Misalnya user baru.

Landing

↓

Register

↓

Login

↓

Isi Profil Usaha

↓

Dashboard

↓

AI Recommendation

↓

Generate Campaign

↓

History
3.5 AI Flow

Nah.

Ini menurut saya pembeda kita.

Trend Data

↓

Cleaning

↓

Prompt Builder

↓

Gemini

↓

Response

↓

Opportunity Engine

↓

Dashboard

Jadi Gemini tidak langsung tampil.

Masih diproses lagi.

Misalnya Gemini berkata

Matcha sedang naik.

Opportunity Engine mengubah menjadi

Opportunity

91

High Potential

Low Competition
3.6 Deployment
React

↓

Vercel

↓

Laravel

↓

Railway

↓

Supabase PostgreSQL

Semuanya cloud.

Struktur Backend

Saya ingin backend benar-benar bersih.

app/

│

├── Http

│

├── Models

│

├── Services

│      ├── AI

│      ├── Trend

│      └── Campaign

│

├── Repositories

│

├── Helpers

│

└── Traits

Kenapa Services?

Karena nanti

GeminiService

TrendService

CampaignService

dipisah.

Struktur Frontend
src/

│

├── pages

├── components

├── layouts

├── hooks

├── services

├── context

├── routes

├── utils

└── assets
Desain Database (Konseptual)

Saya rasa jangan banyak tabel.

Cukup:

users

business_profiles

trend_cache

recommendations

campaigns

history

Nanti bisa berkembang.

AI Service Layer

Ini yang menurut saya akan membuat project scalable.

AIService

│

├── PromptBuilder

├── GeminiClient

├── OpportunityCalculator

└── ResponseFormatter

Jadi kalau nanti ingin pindah dari Gemini ke OpenAI atau model lain, kita cukup mengganti GeminiClient, tanpa mengubah logika aplikasi.
