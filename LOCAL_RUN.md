# Cara Menjalankan Aplikasi Secara Lokal (Local Development Guide)

Panduan ini menjelaskan cara menjalankan website personal dan blog di komputer lokal Anda.

## Prasyarat
- PHP 7.4 atau PHP 8.3 / 8.4
- Composer (PHP Package Manager)
- MySQL Database (`localhost:3306`, user: `root`, password: `your_db_password`)

## Langkah-langkah Instalasi & Menjalankan:

1. **Clone Repository**:
   ```bash
   git clone https://github.com/gorilaee/aju.web.id.git
   ```

2. **Masuk ke Folder Project**:
   ```bash
   cd aju.web.id
   ```
   *Tips Troubleshooting:* Jika Anda mendapati error `Composer could not find a composer.json file`, jalankan `ls` (Linux/Mac) atau `dir` (Windows) untuk memastikan file `composer.json` ada di direktori Anda saat ini. Jika ternyata ada folder `aju.web.id` di dalam folder Anda, masuklah ke dalam folder tersebut (`cd aju.web.id`).

3. **Install Dependencies**:
   ```bash
   composer install
   ```

4. **Buat dan Konfigurasi File `.env`**:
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

5. **Buat Database di MySQL** (jika belum ada):
   ```sql
   CREATE DATABASE IF NOT EXISTS aju_web_id;
   ```

6. **Jalankan Migrasi & Seeder Database**:
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```

8. **Buka di Browser**:
   Buka browser dan akses **`http://127.0.0.1:8000`**.

---
*Akun Admin default untuk CMS:*
- **Email:** `admin@aju.web.id`
- **Password:** `password123`
- **URL Admin:** `http://127.0.0.1:8000/admin`
