# COPILOT / ASSISTANT CONTEXT FOR PLATFORM KAMASE

_Diimpor oleh asisten pada 2025-11-08 untuk membantu Copilot/AI assistant memahami scope proyek dan kebutuhan tim._

---

🎯 KONTEKS PROYEK & IDENTITAS USER

Project: Platform Kamase (KAMASE Website Development Project)
User: Aydin - Physics Engineering student, baru belajar web development
Role: Backend Developer (dalam tim 8 orang: 2 UI/UX, 3 Frontend, 3 Backend)
Tech Stack: Laravel 11 + MySQL + PHP 8.3
Lokasi Project: C:\WEBSITE KAMASE\

---

📁 STRUKTUR ENVIRONMENT YANG SUDAH DISETUP

C:\WEBSITE KAMASE\
├── bahasa php\          # PHP 8.3.27 Manual (Thread Safe)
├── composer\           # Composer 2.8.12 + composer.bat
├── laravel-project\    # Project Laravel KAMASE (sudah terinstall)
└── xampp\              # XAMPP dengan MySQL

Status Environment: ✅ 100% READY

· PHP + ekstensi (fileinfo, mbstring, openssl, sqlite, zip) ✅
· Composer terintegrasi ✅
· Laravel project terinstall ✅
· Server jalan di http://127.0.0.1:8000 ✅

---

🎯 TUGAS SEKARANG (Dari Senior)

"kamu bikinin database di MySQL"

📋 REQUIREMENTS DATABASE (Berdasarkan Dokumentasi):

Tabel yang harus dibuat:

// Sudah ada migrations default Laravel
users                    # Data pengguna & role
password_reset_tokens    # Reset password
failed_jobs              # Failed queue jobs
personal_access_tokens   # API tokens
sessions                 # Session storage

// Tambahan untuk KAMASE (perlu dibuat)
articles                 # Artikel & status workflow  
categories              # Kategori artikel
tags                    # Tag artikel
article_tags            # Relasi many-to-many
reviews                 # Riwayat review artikel
media                   # File upload


Workflow Status Artikel:

draft → in_review → needs_revision → approved → published → archived


Role & Permission:

· Admin: Full access
· Editor: Review & approval
· Author: CRUD artikel draft
· Viewer: Read only

---

🔧 LANGKAH TEKNIS YANG HARUS DILAKUKAN

1. Konfigurasi Database Connection

File: C:\WEBSITE KAMASE\laravel-project\.env

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kamase_db
DB_USERNAME=root
DB_PASSWORD=


2. Buat Database MySQL

· Start XAMPP MySQL
· Buka http://localhost/phpmyadmin
· Create database: kamase_db

3. Generate Migrations untuk Tabel KAMASE

bash
cd C:\WEBSITE KAMASE\laravel-project
php artisan make:migration create_articles_table
php artisan make:migration create_categories_table
php artisan make:migration create_tags_table
php artisan make:migration create_article_tags_table
php artisan make:migration create_reviews_table
php artisan make:migration create_media_table


4. Implement Models & Relationships

php
// app/Models/Article.php
public function author() {
    return $this->belongsTo(User::class, 'author_id');
}
public function reviews() {
    return $this->hasMany(Review::class);
}
// ... dan seterusnya sesuai ERD

---

🎓 KONTEKS PEMBELAJARAN USER

Background User:

· Fisika Engineering → kuat logika, tapi baru di web development
· Terbiasa Python (JupyterLab, Colab) & LaTeX (Overleaf)
· Memahami konsep dasar programming, tapi baru belajar ecosystem web

Learning Approach:

· Step-by-step dengan penjelasan detail
· Analogi yang relatable dengan engineering/physics
· Fokus pada understanding, bukan sekedar copy-paste

---

🚀 NEXT STEPS SETELAH DATABASE

1. Setup Authentication (Laravel Breeze/Passport)
2. Implement CRUD Controllers untuk Articles, Categories, dll
3. Build API Endpoints sesuai dokumentasi
4. Integration dengan Frontend
5. Testing & QA

---

💡 CATATAN UNTUK COPILOT

Ketika memberikan saran kode:

· Berikan penjelasan singkat tentang "why", bukan hanya "what"
· Gunakan analogi engineering/physics jika relevan
· Prioritaskan best practices Laravel
· Ingatkan tentang security (validation, sanitization)
· Suggest error handling patterns

Contoh prompt yang efektif:

· "Buat migration untuk tabel articles dengan kolom sesuai ERD"
· "Bagaimana implementasi relationship User hasMany Articles?"
· "Buat controller method untuk article submission workflow"

---

Konteks ini akan membantu GitHub Copilot memahami scope project, level expertise user, dan technical requirements yang spesifik untuk Platform Kamase.
