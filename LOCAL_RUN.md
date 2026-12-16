# Cara Menjalankan Aplikasi Secara Lokal (Local Development Guide)

Panduan ini menjelaskan cara menjalankan website personal dan blog di komputer lokal Anda.

## Prasyarat
- PHP 7.4 atau PHP 8.3 / 8.4
- Composer (PHP Package Manager)
- MySQL Database (`localhost:3306`, user: `root`, password: `your_db_password`)

## Langkah-langkah Instalasi & Menjalankan:

1. **Clone Repository & Install Dependencies**:
   ```bash
   git clone https://github.com/gorilaee/aju.web.id.git
   cd aju.web.id
   composer install
   ```

2. **Buat dan Konfigurasi File `.env`**:
   Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Kemudian generate Application Key:
   ```bash
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database Anda di dalam `.env` (pastikan `SESSION_DRIVER=file`):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=aju_web_id
   DB_USERNAME=root
   DB_PASSWORD=your_db_password
   SESSION_DRIVER=file
   ```

3. **Buat Database di MySQL** (jika belum ada):
   ```sql
   CREATE DATABASE IF NOT EXISTS aju_web_id;
   ```

4. **Jalankan Migrasi & Seeder Database**:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```

6. **Buka di Browser**:
   Buka browser dan akses **`http://127.0.0.1:8000`**.

---
*Akun Admin default untuk CMS:*
- **Email:** `admin@aju.web.id`
- **Password:** `password123`
- **URL Admin:** `http://127.0.0.1:8000/admin`
