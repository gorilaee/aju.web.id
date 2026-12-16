# Aditya Joko Utomo — Personal Website & Portfolio

A professional personal website, interactive life & career timeline, and blog built for **Aditya Joko Utomo, S.Si**, based on his professional CV. Designed with a clean, minimalist aesthetic inspired by academic research portfolios, featuring light/dark mode support and a complete Admin CMS.

---

## Tech Stack
- **Framework**: Laravel 8 (PHP 7.4 / 8.3+)
- **Database**: MySQL / PostgreSQL
- **Frontend**: Vanilla CSS, Modern HTML5, Responsive Layout, Vector SVG Icons
- **Deployment**: cPanel Shared Hosting (PHP 8.4, No SSH required)

---

## Features
- **Unified Life & Career Timeline**: Chronological timeline combining education (UNPAD Mathematics & LVQ Neural Network thesis) and all career experiences from 2005 to present, complete with organizational instances and icons.
- **Minimalist Aesthetic (Karpathy Style)**: Clean single-column editorial typography, centered profile avatar, and instant Light/Dark theme switching.
- **Blog / Writings Section**: Publishing posts with author attribution and formatted timestamps.
- **Admin CMS**: Secure authentication and full CRUD management for profile bio, education, career history, skills, and blog posts.

---

## Local Development Guide (`LOCAL_RUN.md`)
1. Clone or open project directory.
2. Ensure `.env` is configured with your local database credentials (do not commit `.env`):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=aju_web_id
   DB_USERNAME=root
   DB_PASSWORD=your_password
   SESSION_DRIVER=file
   ```
3. Run migrations and seeders:
   ```bash
   php artisan migrate:fresh --seed
   ```
4. Start local server:
   ```bash
   php artisan serve
   ```
5. Open `http://127.0.0.1:8000`.

---

## Deployment Guide (`CPANEL_DEPLOY.md`)
Refer to `CPANEL_DEPLOY.md` for detailed instructions on deploying to cPanel shared hosting (PHP 8.4, PostgreSQL/MySQL, public folder configuration).
