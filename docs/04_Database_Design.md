> Rancangan awal. Migrasi Laravel menjadi acuan skema aktual. Profil menyimpan province, city, district, village, area_code dan address. Tabel chat_turns menyimpan pertanyaan dan jawaban per user_id dan opportunity_id opsional. Kolom reference_volume dan sample_size di market_insights menyimpan dasar perhitungan baru. Tabel followed_topics menyimpan seri yang diikuti. Tabel ai_logs hanya menyimpan metadata proses. Nilai popularitas dan kecocokan saat analisis disimpan di opportunities.

Database Design
NusaTrend AI

Versi: 1.0

1. Tujuan

Database dirancang untuk menyimpan seluruh informasi yang diperlukan dalam proses analisis peluang bisnis berbasis AI. Desain database harus mendukung pengembangan modular, mudah dikembangkan (scalable), dan mengikuti prinsip normalisasi agar data tetap konsisten.

2. Gambaran Database

Saya mengusulkan untuk MVP hanya menggunakan 7 tabel utama.

users
│
├── business_profiles
│
├── market_insights
│
├── opportunities
│
├── campaigns
│
├── histories
│
└── ai_logs

Jumlah ini tidak terlalu sedikit dan juga tidak berlebihan. Sangat cukup untuk versi pertama.

3. Entity Relationship (Konseptual)
User
 │
 │ 1
 │
 └──────────────∞
                 │
          Business Profile
                 │
                 │ 1
                 │
                 └────────────∞
                              │
                       Opportunity
                              │
             ┌────────────────┴──────────────┐
             │                               │
             │                               │
             ▼                               ▼
       Campaign                         History

Sedangkan Market Insight akan menjadi sumber referensi yang digunakan ketika AI menghasilkan Opportunity.

4. Daftar Tabel
4.1 users

Menyimpan akun pengguna.

Field	Type
id	bigint
name	varchar
email	varchar
password	varchar
role	enum
created_at	timestamp
updated_at	timestamp
4.2 business_profiles

Satu user memiliki satu profil usaha pada MVP.

Field	Type
id	bigint
user_id	FK
business_name	varchar
category	varchar
location	varchar
description	text
target_market	varchar
created_at	timestamp
4.3 market_insights

Ini bukan hanya Google Trends.

Bisa berasal dari banyak sumber.

Field	Type
id	bigint
keyword	varchar
category	varchar
region	varchar
source	varchar
popularity_score	integer
insight_date	date

Contoh

Keyword	Source
Matcha	Google Trends
Es Lumut	TikTok
Kopi Aren	Instagram
4.4 opportunities

Inilah tabel utama aplikasi.

Field	Type
id	bigint
business_id	FK
insight_id	FK
opportunity_score	decimal
competition_level	varchar
risk_level	varchar
recommendation	text
forecast	text
created_at	timestamp
4.5 campaigns

Campaign selalu berasal dari Opportunity.

Field	Type
id	bigint
opportunity_id	FK
caption	text
hashtags	text
promotion_idea	text
created_at	timestamp
4.6 histories

Menyimpan aktivitas pengguna.

Field	Type
id	bigint
user_id	FK
opportunity_id	FK
activity	varchar
created_at	timestamp

Contoh

Melihat rekomendasi

Generate Campaign

Refresh Insight
4.7 ai_logs

Saya sengaja menambahkan tabel ini.

Kenapa?

Karena nanti AI akan menghasilkan banyak response.

Kalau tidak disimpan,

debugging akan sulit.

Field	Type
id	bigint
user_id	FK
prompt	text
response	longtext
model	varchar
processing_time	float
created_at	timestamp

Ini sangat berguna ketika nanti kita ingin mengevaluasi performa AI.

5. Relationship
User
User

↓

1 Business Profile

↓

∞ History

↓

∞ AI Log
Business
Business

↓

∞ Opportunity
Market Insight
Market Insight

↓

∞ Opportunity
Opportunity
Opportunity

↓

∞ Campaign
6. Normalisasi

Database sudah memenuhi hingga Third Normal Form (3NF).

Karena:

Tidak ada atribut yang berulang.
Tidak ada ketergantungan parsial.
Tidak ada ketergantungan transitif.
7. Laravel Model

Nanti migration Laravel akan menghasilkan model seperti ini.

User.php

BusinessProfile.php

MarketInsight.php

Opportunity.php

Campaign.php

History.php

AiLog.php
8. Service Layer

Model tidak akan langsung berisi logika AI.

Semua dipisahkan.

Models

↓

Services

↓

Repositories

↓

Controller

Contohnya

OpportunityService

↓

GeminiService

↓

TrendService

↓

Repository
9. Future Database

Saya juga ingin menyiapkan ruang untuk pengembangan.

Misalnya nanti kita ingin menambahkan:

notifications

competitors

marketplaces

subscriptions

analytics

predictions

Database sekarang masih sangat mudah diperluas.

10. Struktur Migration Laravel

Nanti folder migration akan seperti ini:

database/migrations

2026_create_users_table

2026_create_business_profiles_table

2026_create_market_insights_table

2026_create_opportunities_table

2026_create_campaigns_table

2026_create_histories_table

2026_create_ai_logs_table
