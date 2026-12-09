-- Create tables
DROP TABLE IF EXISTS skills CASCADE;
DROP TABLE IF EXISTS educations CASCADE;
DROP TABLE IF EXISTS experiences CASCADE;
DROP TABLE IF EXISTS profiles CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS cache CASCADE;
DROP TABLE IF EXISTS jobs CASCADE;
DROP TABLE IF EXISTS migrations CASCADE;

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE profiles (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    headline VARCHAR(255) NOT NULL,
    bio TEXT NOT NULL,
    location VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NULL,
    github VARCHAR(255) NULL,
    linkedin VARCHAR(255) NULL,
    website VARCHAR(255) NULL,
    resume_path VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE experiences (
    id SERIAL PRIMARY KEY,
    job_title VARCHAR(255) NOT NULL,
    company VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    start_date VARCHAR(20) NOT NULL,
    end_date VARCHAR(20) NULL,
    is_current BOOLEAN DEFAULT FALSE,
    description TEXT NOT NULL,
    "order" INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE educations (
    id SERIAL PRIMARY KEY,
    degree VARCHAR(255) NOT NULL,
    institution VARCHAR(255) NOT NULL,
    field_of_study VARCHAR(255) NOT NULL,
    start_date VARCHAR(20) NOT NULL,
    end_date VARCHAR(20) NULL,
    description TEXT NOT NULL,
    "order" INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE skills (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(255) NOT NULL,
    proficiency INT NOT NULL,
    "order" INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE cache (
    key VARCHAR(255) PRIMARY KEY,
    value TEXT NOT NULL,
    expiration INT NOT NULL
);

CREATE TABLE jobs (
    id SERIAL PRIMARY KEY,
    queue VARCHAR(255) NOT NULL,
    payload TEXT NOT NULL,
    attempts SMALLINT NOT NULL,
    reserved_at INT NULL,
    available_at INT NOT NULL,
    created_at INT NOT NULL
);

CREATE TABLE migrations (
    id SERIAL PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch INT NOT NULL
);

-- Seed Initial Data
INSERT INTO users (name, email, password, created_at, updated_at)
VALUES ('Admin User', 'admin@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

INSERT INTO profiles (name, headline, bio, location, email, phone, github, linkedin, website, resume_path, created_at, updated_at)
VALUES (
    'Alex Johnson',
    'Senior Full Stack Software Engineer & Cloud Architect',
    'Passionate and results-driven software engineer with over 8 years of experience designing, building, and scaling modern web applications and distributed systems. Expert in PHP, Laravel, TypeScript, React, and PostgreSQL.',
    'San Francisco, CA',
    'alex.johnson@example.com',
    '+1 (555) 234-5678',
    'https://github.com/alexjohnson',
    'https://linkedin.com/in/alexjohnson',
    'https://alexjohnson.dev',
    'resume.pdf',
    NOW(),
    NOW()
);

INSERT INTO experiences (job_title, company, location, start_date, end_date, is_current, description, "order", created_at, updated_at)
VALUES
('Lead Backend Engineer', 'CloudScale Technologies', 'San Francisco, CA', '2022-03', NULL, TRUE, 'Architected and led the migration of monolithic microservices to a high-throughput event-driven Kubernetes architecture.', 1, NOW(), NOW()),
('Senior Full Stack Developer', 'Nexus Digital Solutions', 'Austin, TX', '2019-06', '2022-02', FALSE, 'Developed high-performance web applications using Laravel, Vue.js, and PostgreSQL.', 2, NOW(), NOW());

INSERT INTO educations (degree, institution, field_of_study, start_date, end_date, description, "order", created_at, updated_at)
VALUES
('Master of Science in Computer Science', 'Stanford University', 'Distributed Systems', '2015', '2017', 'Graduated with honors. Focus on distributed databases, fault tolerance, and network security.', 1, NOW(), NOW()),
('Bachelor of Science in Software Engineering', 'UC Berkeley', 'Software Engineering', '2011', '2015', 'Dean''s Honor List. Lead developer for university open-source club.', 2, NOW(), NOW());

INSERT INTO skills (name, category, proficiency, "order", created_at, updated_at)
VALUES
('PHP 8.x', 'Backend', 95, 1, NOW(), NOW()),
('Laravel', 'Backend', 95, 2, NOW(), NOW()),
('TypeScript', 'Frontend', 90, 1, NOW(), NOW()),
('React / Vue', 'Frontend', 90, 2, NOW(), NOW()),
('PostgreSQL', 'Database & DevOps', 90, 1, NOW(), NOW()),
('Docker & Kubernetes', 'Database & DevOps', 85, 2, NOW(), NOW());
