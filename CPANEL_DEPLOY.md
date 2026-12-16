# Panduan Deployment & Migrasi ke cPanel Shared Hosting (Tanpa SSH)

Panduan ini dirancang khusus untuk Anda yang menggunakan hosting cPanel tanpa akses SSH, berjalan pada **PHP 8.4** dan database **PostgreSQL / MySQL**.

---

## Ringkasan Langkah Deployment:
1. Persiapan Build di Komputer Lokal (Export Database & Zip Project)
2. Pembuatan Database & User di cPanel
3. Upload File ke cPanel (File Manager)
4. Penyesuaian `.env` Produksi & App Key
5. Pengaturan Public Folder (.htaccess / Document Root)
6. Migrasi & Seeder Database

---

## Langkah 1: Persiapan di Komputer Lokal

1. **Pastikan file `.env` terkonfigurasi & App Key ter-generate**:
   Di komputer lokal, pastikan Anda telah men-generate Application Key:
   ```bash
   php artisan key:generate
   ```
   (Salin nilai `APP_KEY=` dari file `.env` lokal Anda untuk nantinya ditempel di file `.env` server cPanel).
2. **Clear Cache**:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```
3. **Kompres Project ke ZIP**:
   Pilih seluruh file project (kecuali folder `_build_plan` dan file git), lalu jadikan satu file `.zip` (misal: `aju-web-id.zip`).

---

## Langkah 2: Pembuatan Database di cPanel

1. Login ke **cPanel** hosting Anda.
2. Buka menu **MySQL Database Wizard** (atau **PostgreSQL Database Wizard** sesuai pilihan hosting Anda).
3. Buat database baru (contoh nama: `namadb_aju`).
4. Buat user database dengan password yang kuat dan berikan hak akses **All Privileges**.

---

## Langkah 3: Upload File ke cPanel

1. Buka **File Manager** di cPanel.
2. Masuk ke root direktori public website Anda (biasanya `public_html`).
3. Upload file `aju-web-id.zip` ke dalam `public_html`.
4. Klik kanan pada file zip tersebut, lalu pilih **Extract**.
5. Pindahkan isi folder hasil ekstraksi langsung ke `public_html`.

---

## Langkah 4: Penyesuaian File `.env` & App Key di cPanel

1. Di File Manager cPanel, pastikan opsi **Show Hidden Files (dotfiles)** dicentang.
2. Rename file `.env.example` menjadi `.env`.
3. Edit file `.env` dan sesuaikan dengan konfigurasi cPanel Anda (termasuk `APP_KEY` yang di-generate sebelumnya):
   ```env
   APP_NAME="Aditya Joko Utomo"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://namadomainanda.com
   APP_KEY=base64:XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX=

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=namadb_aju
   DB_USERNAME=namadb_user
   DB_PASSWORD=password_anda_disini
   SESSION_DRIVER=file
   ```
4. Simpan perubahan (`Save Changes`).

---

## Langkah 5: Penyesuaian Public Folder (cPanel Shared Hosting)

Di Laravel, file index utama berada di folder `public/`. Karena di cPanel shared hosting root dokumen biasanya diarahkan ke `public_html`:
1. Pindahkan semua file yang ada di dalam folder `public/` (seperti `index.php`, `favicon.ico`, `.htaccess`, folder `css`, `js`, dll) langsung keluar ke root `public_html`.
2. Edit file `index.php` yang berada di `public_html`:
   Ubah baris berikut:
   ```php
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';
   ```
   Menjadi:
   ```php
   require __DIR__.'/vendor/autoload.php';
   $app = require_once __DIR__.'/bootstrap/app.php';
   ```

---

## Langkah 6: Menjalankan Migrasi & Seeder di cPanel (Tanpa SSH)

1. Buat file baru di root project bernama `run-migrate.php`:
   ```php
   <?php
   require __DIR__.'/vendor/autoload.php';
   $app = require_once __DIR__.'/bootstrap/app.php';
   $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
   
   $status = $kernel->call('migrate:fresh', ['--seed' => true, '--force' => true]);
   echo "Migration & Seeding Status code: " . $status;
   ```
2. Akses file tersebut melalui browser: `https://namadomainanda.com/run-migrate.php`.
3. Setelah muncul tulisan status, **segera hapus file `run-migrate.php`** dari File Manager cPanel demi keamanan.

---
Selesai! Website personal dan blog Anda kini sudah online di shared hosting cPanel dengan PHP 8.4.
