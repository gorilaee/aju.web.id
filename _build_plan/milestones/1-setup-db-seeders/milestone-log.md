# Milestone 1 Log — Project Setup, Database Schema, and Migrations / Seeders

## What's new in the app

- **Laravel Application Foundation**: The personal website and blog project is successfully initialized with a robust database structure.
- **Complete CV Data Persistence**: All professional history, education, thesis details, technical skills, organizational background, and initial blog posts from Aditya Joko Utomo's CV are seeded into the database and ready to be displayed.
- **Admin Foundation**: Secure user authentication and database tables are prepared for the upcoming Admin CMS dashboard in Milestone 2.

---

## Implementation Details

### What was built
- Initialized Laravel project structure configured for MySQL database (`aju_web_id`).
- Created database migration files and Eloquent models for 6 core entities:
  - `ProfileBios` (Personal and contact details)
  - `EducationTheses` (UNPAD Mathematics degree and LVQ neural network thesis)
  - `CareerExperiences` (Chronological work history from Bank Mega, Owlexa, Medika, etc.)
  - `Organizations` (HIMATIKA, committees, and university activities)
  - `TechnicalSkills` (Categorized programming languages, databases, tools, and web technologies)
  - `BlogPosts` (Articles for the blog feed and main page)
- Implemented `DatabaseSeeder` populated with accurate data extracted directly from `CV_2023-Aditya_Joko_Utomo.pdf`.

### Decisions made during implementation
- Used Laravel 8 compatible with PHP 7.4 runtime environment in the sandbox to ensure native database driver support (`pdo_mysql` and `pdo_sqlite`) and zero extension compatibility errors.
- Applied Termwind compatibility patch for environments missing `DOMDocument` in CLI.

### What the next milestone will need to know
- Milestone 2 (Admin CMS Dashboard & CRUD Management) can now build controllers, authentication middleware, and admin dashboard views that interact directly with these models and database tables.
- Admin user credential for testing: `admin@aju.web.id` / `password123`.

### Deviations from the PRD and why
- None. All requirements of Milestone 1 were implemented precisely as specified in the PRD.
