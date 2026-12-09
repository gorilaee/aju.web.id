# Deployment & Migration Guide for cPanel Shared Hosting

This guide outlines step-by-step instructions for deploying and migrating this Laravel application on cPanel shared hosting environments where **shell (SSH) access or running `php artisan` commands on the server is not available**.

---

## Prerequisites
- **Hosting**: cPanel shared hosting supporting PHP 8.2 or higher.
- **Database**: PostgreSQL (or MySQL) database provided via cPanel.
- **Local Machine**: Access to local terminal for building assets and preparing database dumps.

---

## Step 1: Prepare Assets Locally (Build)

Before uploading to cPanel, compile your frontend assets locally:

1. Ensure your `.env` or production configurations are ready.
2. Run the production build command for Vite & Tailwind CSS:
   ```bash
   npm run build
   ```
   This generates compiled assets inside `public/build/`.

3. Create a clean archive (ZIP) of your project files (excluding `node_modules`, `tests`, and local `.env`).

---

## Step 2: Upload Files via cPanel File Manager or FTP

1. Log in to your **cPanel**.
2. Open **File Manager** and navigate to your public web root (typically `public_html`, or a subfolder like `public_html/cv`).
3. Upload your project ZIP archive and extract it.
4. **Important (Document Root Configuration)**:
   - Laravel expects requests to enter through the `public/` directory.
   - If deploying to a subdomain or addon domain in cPanel, set the **Document Root** in **Domains / Subdomains** to point to the Laravel `public` folder (e.g., `/home/username/public_html/public`).
   - Alternatively, if deploying in the main `public_html` folder, move all contents of the Laravel `public/` folder directly into `public_html/`, and edit `public_html/index.php` to adjust paths pointing to `../vendor` and `../bootstrap`.

---

## Step 3: Database Setup & Migration (No Shell Required)

Since shell commands (`php artisan migrate`) cannot be run on shared hosting, database tables and seed data are set up via database export/import:

1. In cPanel, go to **PostgreSQL Database Wizard** (or **MySQL Database Wizard**).
2. Create a new database (e.g., `username_revamp_aju`) and a database user with full privileges. Note down the database name, username, and password.
3. **Export Database Schema & Data**:
   - On your local development machine or via a local database tool, export your database (migrations + seeded CV data) as an SQL dump file (`database_backup.sql`).
4. **Import into cPanel**:
   - In cPanel, open **phpPgAdmin** (or **phpMyAdmin** if using MySQL).
   - Select your newly created database on the left sidebar.
   - Click the **Import** tab, choose your `database_backup.sql` file, and click **Go**.
   - This instantly creates all tables (`profiles`, `experiences`, `education`, `skills`, `users`, etc.) and populates them with your CV data without running artisan commands on the server.

---

## Step 4: Configure Environment (`.env`) on the Server

1. In cPanel File Manager, locate `.env.example` in your project root, rename/copy it to `.env`.
2. Edit `.env` with your production details:
   ```env
   APP_NAME="Alex Johnson - CV & Portfolio"
   APP_ENV=production
   APP_KEY=base64:YOUR_GENERATED_APP_KEY_HERE
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=your_cpanel_db_name
   DB_USERNAME=your_cpanel_db_user
   DB_PASSWORD=your_secure_db_password

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
   *(Note: You can generate an `APP_KEY` locally by running `php artisan key:generate --show` on your machine and copying the resulting string).*

---

## Step 5: File Permissions & Security Check

1. Ensure storage and cache directories are writable by the web server:
   - `storage/` (recursive, permission 755 or 775)
   - `bootstrap/cache/` (permission 755 or 775)
2. Ensure that sensitive files (like `.env`, `composer.json`, `_build_plan/`) are protected or not publicly accessible from the web browser (by ensuring your web root points strictly to the `public/` directory).

---

## Verification
Visit your domain (`https://yourdomain.com`) in your browser. The responsive CV home page should load instantly, displaying your professional profile, career timeline, education, and skills populated from the database.
