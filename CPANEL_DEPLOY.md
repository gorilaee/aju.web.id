# Panduan Deployment & Migrasi ke cPanel Shared Hosting (Tanpa SSH)

Panduan ini dirancang khusus untuk Anda yang menggunakan hosting cPanel tanpa akses SSH, berjalan pada **PHP 8.4** dan database **PostgreSQL / MySQL**.

---

## Ringkasan Langkah Deployment:
1. Persiapan Build di Komputer Lokal (Export Database & Zip Project)
2. Pembuatan Database & User di cPanel
3. Upload File ke cPanel (File Manager)
4. Penyesuaian `.env` Produksi
5. Pengaturan Public Folder (.htaccess / Document Root)

---

## Langkah 1: Persiapan di Komputer Lokal

1. **Build / Clear Cache** di komputer lokal sebelum di-zip:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```
2. **Export Database / Seed SQL**:
   Jika Anda menggunakan MySQL atau PostgreSQL lokal, export struktur tabel dan data seed Anda ke file `.sql` (misal: `aju_web_id_production.sql`), atau gunakan script seeder Laravel setelah migrasi di server.
3. **Kompres Project ke ZIP**:
   Pilih seluruh file project (kecuali folder `_build_plan` dan file git jika tidak perlu), lalu jadikan satu file `.zip` (misal: `aju-web-id.zip`). *Catatan penting: Jangan ikutkan folder `_build_plan` karena bersifat sementara.*

---

## Langkah 2: Pembuatan Database di cPanel

1. Login ke **cPanel** hosting Anda.
2. Buka menu **MySQL Database Wizard** (atau **PostgreSQL Database Wizard** sesuai pilihan hosting Anda).
3. Buat database baru (contoh nama: `namadb_aju`).
4. Buat user database dengan password yang kuat (catat nama user dan password ini).
5. Berikan hak akses **All Privileges** (Semua Hak Istimewa) untuk user tersebut ke database.

---

## Langkah 3: Upload File ke cPanel

1. Buka **File Manager** di cPanel.
2. Masuk ke root direktori public website Anda (biasanya `public_html`).
3. Upload file `aju-web-id.zip` ke dalam `public_html`.
4. Klik kanan pada file zip tersebut, lalu pilih **Extract**.
5. Pindahkan isi folder hasil ekstraksi (jika terbungkus folder) langsung ke `public_html` (atau subdomain folder Anda).

---

## Langkah 4: Penyesuaian File `.env` di cPanel

1. Di File Manager cPanel, pastikan opsi **Show Hidden Files (dotfiles)** dicentang pada Settings.
2. Cari file `.env` (atau rename `.env.example` menjadi `.env`).
3. Edit file `.env` dan sesuaikan dengan konfigurasi cPanel Anda:
   ```env
   APP_NAME="Aditya Joko Utomo"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://namadomainanda.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=namadb_aju
   DB_USERNAME=namadb_user
   DB_PASSWORD=password_anda_disini
   ```
   *(Jika menggunakan PostgreSQL, ubah `DB_CONNECTION=pgsql` dan sesuaikan port PostgreSQL cPanel Anda).*

4. Simpan perubahan (`Save Changes`).

---

## Langkah 5: Penyesuaian Public Folder (cPanel Shared Hosting)

Di Laravel, file index utama berada di folder `public/`. Karena di cPanel shared hosting root dokumen biasanya diarahkan ke `public_html`, ada 2 cara agar website Anda berjalan sempurna tanpa SSH:

### Cara A: Memindahkan isi folder `public/` ke root `public_html`
1. Pindahkan semua file yang ada di dalam folder `public/` (seperti `index.php`, `favicon.ico`, `.htaccess`, folder `css`, `js`, dll) langsung keluar ke root `public_html`.
2. Edit file `index.php` yang sekarang berada di `public_html` menggunakan Edit di File Manager cPanel:
   Ubah baris berikut:
   ```php
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';
   ```
   Menjadi (sesuaikan dengan posisi folder vendor & bootstrap Anda):
   ```php
   require __DIR__.'/vendor/autoload.php';
   $app = require_once __DIR__.'/bootstrap/app.php';
   ```
3. Selesai! Website Anda sekarang dapat diakses langsung melalui domain Anda.

---

## Langkah 6: Menjalankan Migrasi & Seeder di cPanel (Tanpa SSH)

Karena cPanel Anda tidak memiliki akses SSH, Anda dapat menjalankan migrasi secara aman melalui script PHP kecil di browser atau melalui fitur migrasi di code.

1. Buat file baru di root project bernama `run-migrate.php`:
   ```php
   <?php
   // Letakkan di root folder project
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
