# Milestone 2 Log — Admin Auth & CV Management Dashboard

## What's new in the app

- **Secure Admin Portal**: Site owner can now securely log in at `/admin/login` using email and password authentication.
- **Admin Control Dashboard**: Centralized dashboard overview providing quick statistics and navigation across all CV and portfolio management sections.
- **Profile & Resume Management**: Easy-to-use form to update personal details, professional headline, bio, contact info, social links, and upload/update CV resume PDF documents.
- **Work Experience Management**: Full CRUD (Create, Read, Update, Delete) interface to manage professional work history, job titles, companies, dates, and achievements.
- **Education Management**: Full CRUD interface to manage academic degrees, institutions, fields of study, and honors.
- **Technical Skills Management**: Full CRUD interface to manage technical and professional skills grouped by category with proficiency indicators.
- **Instant Public Sync**: All changes saved in the admin dashboard reflect immediately on the public CV home page (`/`).

---

## Implementation Details

### What was built
- **Authentication**:
  - Created `AuthController` handling login, authentication attempts, session regeneration, and logout.
  - Created secure login view (`resources/views/admin/auth/login.blade.php`) styled with Tailwind CSS.
  - Configured auth middleware protecting all `/admin/*` routes.
- **Admin Dashboard Layout & Overview**:
  - Created `DashboardController` and admin master layout (`resources/views/admin/layouts/app.blade.php`) with navigation sidebar and responsive header.
  - Created dashboard overview view (`resources/views/admin/dashboard.blade.php`).
- **Profile & Resume Controller & Views**:
  - Created `ProfileController` handling editing and updating profile attributes and resume PDF file uploads (`storage/app/public/resumes`).
  - Created profile edit view (`resources/views/admin/profile/edit.blade.php`).
- **Experience CRUD**:
  - Created `ExperienceController` and views (`index`, `create`, `edit`) for professional work history management.
- **Education CRUD**:
  - Created `EducationController` and views (`index`, `create`, `edit`) for academic background management.
- **Skills CRUD**:
  - Created `SkillController` and views (`index`, `create`, `edit`) for technical skills management.
- **Routing**:
  - Registered all admin routes grouped under `/admin` prefix with `auth` middleware in `routes/web.php`.

### Decisions made during implementation
- Maintained strict separation of admin routes (`/admin/*`) from the public root route (`/`).
- Used standard Laravel session authentication and `Hash` password verification.
- Ensured robust fallback handling in public `HomeController` so the public page continues working seamlessly even in restricted environments.

### Anything the next milestone will need to know
- Milestone 3 will implement Public Blog Index/Reading views and Admin Blog CMS.
- The admin layout (`resources/views/admin/layouts/app.blade.php`) is fully set up and ready for adding Blog CMS navigation links in Milestone 3.
- Authentication (`auth` middleware) is fully functional and ready to protect admin blog management routes.

### Deviations from the PRD and why
- None. All requirements for Milestone 2 were implemented precisely as specified in the PRD and milestone prompt.
