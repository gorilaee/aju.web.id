# Milestone 2 — Admin Auth & CV Management Dashboard Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Implement secure admin authentication (`/admin/login`), an authenticated admin dashboard, profile/resume management, and full CRUD for work experience, education, and technical skills, ensuring updates reflect immediately on the public home page.

**Architecture:** Session-based authentication protecting `/admin/*` routes via middleware, dedicated controllers for Profile, Experience, Education, and Skills management, and clean Tailwind-styled views integrated with the existing Laravel backend and PostgreSQL/fallback models.

**Tech Stack:** Laravel 11, Blade templating, Tailwind CSS, Eloquent ORM.

**Spec:** `_build_plan/prd.md` and `_build_plan/milestones/2-admin-auth-cv-editor/prompt.md`.

## Global Constraints

- Single-admin authentication (email/password).
- PostgreSQL database (with robust fallback handling for local/CLI preview).
- Tailwind CSS styling matching the existing professional design system.
- Strict adherence to Milestone 2 scope (no blog features yet).

## Review Focus

1. **Authentication Bypass:** Unauthorized users attempting to access `/admin/*` must be redirected to `/admin/login`.
2. **Validation Integrity:** Missing or invalid fields on CRUD forms must return validation errors without crashing or corrupting data.
3. **Resume File Upload:** Secure upload and storage of resume PDF files in public storage.
4. **Immediate Public Sync:** Updates made in admin dashboard must appear instantly on the public home page (`/`).
5. **Database Resilience:** Fallback handling robust against unseeded or empty database states.

---

### Task 1: Admin Authentication & Middleware

**Files:**
- Create: `app/Http/Controllers/Admin/AuthController.php`
- Create: `app/Http/Middleware/AdminAuthenticate.php`
- Modify: `routes/web.php`
- Create: `resources/views/admin/auth/login.blade.php`

**Interfaces:**
- Consumes: `App\Models\User`
- Produces: `/admin/login` (GET/POST), `/admin/logout` (POST/GET), Admin Auth Middleware.

- [ ] **Step 1: Create login view `resources/views/admin/auth/login.blade.php`**
- [ ] **Step 2: Create `AuthController` handling showLogin, login, logout**
- [ ] **Step 3: Register admin routes in `routes/web.php`**
- [ ] **Step 4: Test login functionality with seeded credentials (`admin@example.com` / `password`)**
- [ ] **Step 5: Commit changes**

### Task 2: Admin Dashboard Layout & Overview

**Files:**
- Create: `app/Http/Controllers/Admin/DashboardController.php`
- Create: `resources/views/admin/layouts/app.blade.php`
- Create: `resources/views/admin/dashboard.blade.php`
- Modify: `routes/web.php`

**Interfaces:**
- Consumes: Admin Auth middleware
- Produces: `/admin` dashboard home view with navigation sidebar/header.

- [ ] **Step 1: Create admin layout view with sidebar navigation**
- [ ] **Step 2: Create `DashboardController` and dashboard home view**
- [ ] **Step 3: Secure admin routes with auth middleware group**
- [ ] **Step 4: Commit changes**

### Task 3: CV Profile & Resume Management

**Files:**
- Create: `app/Http/Controllers/Admin/ProfileController.php`
- Create: `resources/views/admin/profile/edit.blade.php`
- Modify: `routes/web.php`

**Interfaces:**
- Consumes: `App\Models\Profile`
- Produces: Profile edit form and update handler (including resume PDF upload).

- [ ] **Step 1: Create `ProfileController` with edit and update methods**
- [ ] **Step 2: Create profile edit view with form fields and file upload**
- [ ] **Step 3: Add profile routes to admin group in `routes/web.php`**
- [ ] **Step 4: Commit changes**

### Task 4: Work Experience CRUD

**Files:**
- Create: `app/Http/Controllers/Admin/ExperienceController.php`
- Create: `resources/views/admin/experiences/index.blade.php`, `create.blade.php`, `edit.blade.php`
- Modify: `routes/web.php`

**Interfaces:**
- Consumes: `App\Models\Experience`
- Produces: Full CRUD interface for work experiences.

- [ ] **Step 1: Create `ExperienceController` with index, create, store, edit, update, destroy**
- [ ] **Step 2: Create Blade views for experience listing and forms**
- [ ] **Step 3: Register experience resource routes in admin group**
- [ ] **Step 4: Commit changes**

### Task 5: Education CRUD

**Files:**
- Create: `app/Http/Controllers/Admin/EducationController.php`
- Create: `resources/views/admin/educations/index.blade.php`, `create.blade.php`, `edit.blade.php`
- Modify: `routes/web.php`

**Interfaces:**
- Consumes: `App\Models\Education`
- Produces: Full CRUD interface for education history.

- [ ] **Step 1: Create `EducationController` with full CRUD actions**
- [ ] **Step 2: Create Blade views for education management**
- [ ] **Step 3: Register education resource routes in admin group**
- [ ] **Step 4: Commit changes**

### Task 6: Technical Skills CRUD

**Files:**
- Create: `app/Http/Controllers/Admin/SkillController.php`
- Create: `resources/views/admin/skills/index.blade.php`, `create.blade.php`, `edit.blade.php`
- Modify: `routes/web.php`

**Interfaces:**
- Consumes: `App\Models\Skill`
- Produces: Full CRUD interface for technical skills grouped by category.

- [ ] **Step 1: Create `SkillController` with full CRUD actions**
- [ ] **Step 2: Create Blade views for skill management**
- [ ] **Step 3: Register skill resource routes in admin group**
- [ ] **Step 4: Commit changes**

### Task 7: Verification & Milestone Log

**Files:**
- Create: `_build_plan/milestones/2-admin-auth-cv-editor/milestone-log.md`

**Interfaces:**
- Consumes: All controllers and views built in Tasks 1-6.
- Produces: Completed Milestone 2 log and verification.

- [ ] **Step 1: Test complete auth and CV editing flow**
- [ ] **Step 2: Verify changes reflect immediately on public home page (`/`)**
- [ ] **Step 3: Write `milestone-log.md`**
- [ ] **Step 4: Final commit**
