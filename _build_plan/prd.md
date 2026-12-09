# Personal Website & CV Upgrade

> **About these build-plan files:** Everything in `_build_plan/` (this PRD and the per-milestone folders) is a **temporary documentation and guidance artifact** for the initial build-out of this codebase. These files are not functional — no code, configuration, runtime logic, tests, or deployment process should import, read, reference, or depend on anything in `_build_plan/`. Once the initial milestones are built and shipped, the entire `_build_plan/` folder is expected to be deleted from the codebase. Do not treat it as long-living documentation.

## What we're building

A professional personal website built with Laravel 13 and PostgreSQL, replacing the legacy single-file PHP setup. It features a dynamic Curriculum Vitae (CV) and portfolio home page, a fully authenticated Admin Dashboard to easily update CV contents and manage blog posts, and a public Blog section displaying all published articles. The app uses Laravel, PostgreSQL, Blade templates, and Tailwind CSS.

---

### What the app does

- **Dynamic CV & Portfolio Home Page**: Public-facing landing page displaying About Me, work experience timeline, education, categorized skills, and resume download.
- **Public Blog Section**: Chronological index of published blog posts and individual article reading views with clean typography.
- **Secure Admin Authentication**: Protected login system ensuring only the site owner can access backend management dashboards.
- **Admin CV Management**: Backend forms to easily update profile details, work history, education, and skills dynamically.
- **Admin Blog CMS**: Full CRUD interface to create, edit, publish, and delete blog articles.

---

### Already provided by Laravel & PostgreSQL

- Eloquent ORM & Migrations
- Routing & Middleware
- Session-based Authentication
- Blade Templating & Vite Asset Compiling

---

### Out of scope

- **Public comments on blog posts** — no moderation or spam setup needed for v1.
- **Multi-user / Team accounts** — strictly single-admin website.
- **Newsletter / Email subscriptions** — no subscriber list management for v1.
- **Advanced search & tag filtering** — simple chronological blog list for v1.
- **OAuth / Social login** — standard secure email/password auth for admin login.

---

### Data model

#### User (Admin)
- `name` — Admin user's display name
- `email` — Login email address
- `password` — Securely hashed login password

Related to · None (Standalone Admin)

#### Profile / CV Content
- `bio & details` — Name, headline, professional summary bio, location, and social links
- `experiences` — Work history items (job title, company, dates, description)
- `education` — Academic degrees and certifications
- `skills` — Categorized technical and professional skills

Related to · Managed by Admin

#### Post (Blog)
- `title & slug` — Article headline and URL-friendly slug
- `content & excerpt` — Full article body and summary excerpt
- `published_at` — Publication date (null for drafts)

Related to · Authored by Admin

---

## Milestone 1 — Project Foundation & CV Home Page

Initializes the Laravel project, configures PostgreSQL connection, creates database migrations and seeders for CV content, and renders the public-facing CV and portfolio home page.

### What gets built
- Laravel project setup and PostgreSQL database configuration
- Database migrations for profile, experience, education, and skills
- Seeders with initial sample CV data
- Public responsive CV home page with Tailwind CSS

### What milestone 1 explicitly does NOT include
- Admin login authentication
- Admin dashboard editing screens
- Blog posts and CMS

### Done when
Visiting the root URL in the browser displays the fully styled CV and portfolio home page populated from PostgreSQL database records.

---

## Milestone 2 — Admin Auth & CV Management Dashboard

Implements secure admin authentication and an authenticated admin dashboard to update CV profile details, work experiences, education history, and skills.

### What gets built
- Secure admin login and session authentication
- Admin dashboard home / layout
- Forms to update CV profile info and upload resume
- CRUD management for Experience, Education, and Skills

### What milestone 2 explicitly does NOT include
- Blog posts and article management
- Public blog index and detail pages

### Done when
Admin can log in securely at `/admin/login`, update CV details and work experience in the dashboard, and see changes reflected immediately on the public home page.

---

## Milestone 3 — Public Blog & Admin Blog CMS

Adds blog database models, public-facing blog listing and reading pages, and full admin CMS capabilities to write, edit, publish, and delete blog articles.

### What gets built
- Blog post migration and model
- Public blog index list and single post reading view
- Admin blog management dashboard
- Admin create, edit, publish/draft, and delete blog post actions

### What milestone 3 explicitly does NOT include
- Public comments and reactions
- Advanced tag filtering and search

### Done when
Admin can create and publish blog posts in the dashboard, and visitors can browse the blog list and read published articles smoothly.
