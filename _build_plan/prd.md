# Aditya Joko Utomo — Personal Website & Blog

> **About these build-plan files:** Everything in `_build_plan/` (this PRD and the per-milestone folders) is a **temporary documentation and guidance artifact** for the initial build-out of this codebase. These files are not functional — no code, configuration, runtime logic, tests, or deployment process should import, read, reference, or depend on anything in `_build_plan/`. Once the initial milestones are built and shipped, the entire `_build_plan/` folder is expected to be deleted from the codebase. Do not treat it as long-living documentation.

## What we're building

A comprehensive, engaging, and elegant personal website and portfolio for Aditya Joko Utomo, S.Si, showcasing his 15+ years of IT programming experience, education, skills, and career history based on his CV. The application is built using Laravel, featuring an Admin CMS dashboard to manage all CV data and blog posts, a public profile presentation that is warm and attractive rather than stiff, a blog feed on the main page, and detailed guides for running locally (MySQL) and deploying/migrating to cPanel shared hosting (PHP 8.4 and PostgreSQL/MySQL).

---

### What the app does

- **Attractive Public Profile**: Presents Aditya's personal bio, UNPAD Mathematics education, thesis, organizational history, and full career timeline in an engaging, modern layout.
- **Blog & Article Feed**: Displays published articles and thoughts on the main page and dedicated blog pages with clean typography.
- **Admin CMS Dashboard**: Secure admin authentication to manage profile data, career history, skills, education, and blog posts effortlessly.
- **Deployment & Migration Guides**: Comprehensive instructions for local development (MySQL) and cPanel shared hosting migration (PHP 8.4 & PostgreSQL/MySQL), including SQL deployment scripts and steps.

---

### Already provided by Laravel Starter Stack

- Routing & Middleware
- Eloquent ORM & Migrations
- Blade Templating Engine
- Authentication scaffolding

---

### Out of scope

- Multi-user roles — Single admin user is sufficient for personal site management.
- Visitor comment system — Kept focused on professional presentation and blog publishing.
- Advanced analytics dashboard — Deferred to future versions (v2 roadmap).
- Automated social media scraping — Content managed directly via Admin CMS.

---

### Data model

#### AdminUser
- name — Admin display name
- email — Login email address
- password — Encrypted password for admin access
*Related to* · Authentication for CMS

#### ProfileBio
- fullName — Aditya Joko Utomo, S.Si
- birthInfo — Jakarta, 21 Juli 1985
- address — Puri Bintaro, Tangerang
- contacts — Email & phone numbers
*Related to* · Public Hero & About sections

#### EducationThesis
- institution — Universitas Padjadjaran (UNPAD) Bandung
- degree — Sarjana Sains (Mathematics, Computer Science)
- thesis — LVQ Neural Network for Gas Recognition
*Related to* · Education & Academic Background

#### CareerExperience
- company — Company / Institution name (Bank Mega, Owlexa, etc.)
- position — Job title & role description
- period — Start and end dates
- responsibilities — Tasks and tools used
*Related to* · Career Timeline Section

#### Organization
- name — Organization or committee name
- role — Role/position held
- period — Year / period
*Related to* · Organizational Experience Section

#### TechnicalSkill
- category — Category (Languages, Databases, Frameworks, Tools)
- skillsList — List of skills and proficiency levels
*Related to* · Skills Section

#### BlogPost
- title — Post title
- slug — URL slug
- content — Full article content
- isPublished — Publish status flag
*Related to* · Blog & Main Page Feed

---

## Milestone 1 — Project Setup, Database Schema, and Migrations / Seeders

Initializes the Laravel project structure, configures database connections (local MySQL and production PostgreSQL/MySQL), creates all database migrations, and populates seeders with complete CV data.

### What gets built

- Laravel project initialization & environment configuration
- Database migrations for Admin, Profile, Education, Career, Organizations, Skills, and Blog Posts
- Database seeders populated with all data from Aditya's CV

### What milestone 1 explicitly does NOT include

- Admin CMS frontend & CRUD controllers
- Public visitor views

### Done when

Migrations run successfully against local MySQL and seeders populate all CV records correctly.

---

## Milestone 2 — Admin CMS Dashboard & CRUD Management

Implements secure admin authentication and full CRUD interfaces for managing profile details, career history, skills, education, and blog posts.

### What gets built

- Secure admin login & session protection
- Admin dashboard overview & navigation
- Full CRUD management for Profile, Education, Career, Organizations, Skills, and Blog Posts

### What milestone 2 explicitly does NOT include

- Public frontend layout pages
- Deployment guides

### Done when

Admin can log in securely and create, read, update, and delete CV profile entries and blog posts.

---

## Milestone 3 — Attractive Public Profile, Blog Feed, and cPanel Deployment Guide

Builds an engaging, modern, and easy-to-read public landing page presenting Aditya's background and CV data attractively, along with blog viewing pages and comprehensive deployment/migration documentation.

### What gets built

- Engaging public profile landing page (bio, career timeline, education, skills, organizations)
- Blog feed on main page and dedicated article reader pages
- Detailed local run instructions & cPanel shared hosting deployment/migration guide (SQL scripts, public folder setup)

### What milestone 3 explicitly does NOT include

- Advanced visitor features (comments, social scraping)

### Done when

Public visitors can view an attractive personal portfolio and blog feed, and the deployment guide covers local MySQL and cPanel PostgreSQL migration steps completely.
