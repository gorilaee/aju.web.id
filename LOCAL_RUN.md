# Cara Menjalankan Aplikasi Secara Lokal (Local Development Guide)

Panduan ini menjelaskan cara menjalankan website personal dan blog di komputer lokal Anda.

## Prasyarat
- PHP 7.4, 8.0, 8.1, 8.2, 8.3, 8.4, atau 8.5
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

3. **Install Dependencies** (Gunakan `--ignore-platform-reqs` jika menggunakan PHP 8.4/8.5):
   ```bash
   composer install --ignore-platform-reqs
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

7. **Jalankan Server Lokal (Pilih salah satu cara):**

   * **Cara A (Sangat Direkomendasikan untuk Laravel - Tanpa Konfigurasi Apache/XAMPP):**
     Jalankan build-in development server Laravel dari terminal di dalam folder project:
     ```bash
     php artisan serve
     ```
     Buka browser di: **`http://127.0.0.1:8000`**

   * **Cara B (Jika Menggunakan Apache / XAMPP htdocs):**
     Jika Anda menempatkan project di dalam folder `htdocs`, pastikan Anda mengakses folder **`public/`**-nya, bukan folder utamanya:
     **`http://localhost/aju_web_id/public/`**
     *(Karena entry point utama Laravel berada di dalam folder `public/index.php`).*

---
*Akun Admin default untuk CMS:*
- **Email:** `admin@aju.web.id`
- **Password:** `password123`
- **URL Admin:** `http://127.0.0.1:8000/admin` (atau `/aju_web_id/public/admin` jika via XAMPP)
