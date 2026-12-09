<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CvSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User for future milestones
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        // Create Profile
        Profile::truncate();
        Profile::create([
            'name' => 'Alex Johnson',
            'headline' => 'Senior Full Stack Software Engineer & Cloud Architect',
            'bio' => 'Passionate and results-driven software engineer with over 8 years of experience designing, building, and scaling modern web applications and distributed systems. Expert in PHP, Laravel, TypeScript, React, and PostgreSQL, with a strong focus on clean architecture, performance optimization, and developer experience.',
            'location' => 'San Francisco, CA',
            'email' => 'alex.johnson@example.com',
            'phone' => '+1 (555) 234-5678',
            'github' => 'https://github.com/alexjohnson',
            'linkedin' => 'https://linkedin.com/in/alexjohnson',
            'website' => 'https://alexjohnson.dev',
            'resume_path' => 'resume.pdf',
        ]);

        // Create Experiences
        Experience::truncate();
        Experience::insert([
            [
                'job_title' => 'Lead Backend Engineer',
                'company' => 'CloudScale Technologies',
                'location' => 'San Francisco, CA',
                'start_date' => '2022-03',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Architected and led the migration of monolithic microservices to a high-throughput event-driven architecture handling over 10M daily API requests. Mentored junior and mid-level engineers, enforced rigorous code review standards, and optimized database query performance reducing p99 latency by 45%.',
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'job_title' => 'Senior Full Stack Developer',
                'company' => 'Nexus Digital Solutions',
                'location' => 'Austin, TX',
                'start_date' => '2019-06',
                'end_date' => '2022-02',
                'is_current' => false,
                'description' => 'Developed robust enterprise SaaS web applications using Laravel, Vue.js, and PostgreSQL. Integrated third-party payment gateways (Stripe, PayPal), implemented secure OAuth2 authentication flows, and automated CI/CD pipelines via GitHub Actions.',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'job_title' => 'Software Engineer',
                'company' => 'WebCraft Interactive',
                'location' => 'Seattle, WA',
                'start_date' => '2017-08',
                'end_date' => '2019-05',
                'is_current' => false,
                'description' => 'Built responsive client-facing web applications and custom content management systems using PHP, JavaScript, MySQL, and Tailwind CSS. Collaborated closely with UI/UX designers to translate wireframes into pixel-perfect, accessible user interfaces.',
                'order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create Education
        Education::truncate();
        Education::insert([
            [
                'degree' => 'Master of Science in Computer Science',
                'institution' => 'Stanford University',
                'field_of_study' => 'Distributed Systems & Artificial Intelligence',
                'start_date' => '2015',
                'end_date' => '2017',
                'is_current' => false,
                'description' => 'Graduated with honors. Focuses on distributed algorithms, database internals, and advanced software engineering principles.',
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'degree' => 'Bachelor of Science in Software Engineering',
                'institution' => 'University of California, Berkeley',
                'field_of_study' => 'Software Engineering',
                'start_date' => '2011',
                'end_date' => '2015',
                'is_current' => false,
                'description' => 'Dean’s Honor List. Active member of the ACM programming team and lead organizer of annual hackathons.',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create Skills
        Skill::truncate();
        Skill::insert([
            // Backend
            ['name' => 'PHP 8.x', 'category' => 'Backend', 'proficiency' => 95, 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Laravel', 'category' => 'Backend', 'proficiency' => 95, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Node.js & Express', 'category' => 'Backend', 'proficiency' => 85, 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Python & FastAPI', 'category' => 'Backend', 'proficiency' => 80, 'order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'REST & GraphQL APIs', 'category' => 'Backend', 'proficiency' => 90, 'order' => 5, 'created_at' => now(), 'updated_at' => now()],

            // Frontend
            ['name' => 'TypeScript / JavaScript', 'category' => 'Frontend', 'proficiency' => 90, 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'React & Next.js', 'category' => 'Frontend', 'proficiency' => 85, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Vue.js', 'category' => 'Frontend', 'proficiency' => 85, 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'proficiency' => 95, 'order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'HTML5 & CSS3', 'category' => 'Frontend', 'proficiency' => 95, 'order' => 5, 'created_at' => now(), 'updated_at' => now()],

            // Database & DevOps
            ['name' => 'PostgreSQL', 'category' => 'Database & DevOps', 'proficiency' => 90, 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'MySQL / Redis', 'category' => 'Database & DevOps', 'proficiency' => 85, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Docker & Kubernetes', 'category' => 'Database & DevOps', 'proficiency' => 80, 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'AWS (EC2, S3, RDS, Lambda)', 'category' => 'Database & DevOps', 'proficiency' => 85, 'order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'CI/CD (GitHub Actions)', 'category' => 'Database & DevOps', 'proficiency' => 90, 'order' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
