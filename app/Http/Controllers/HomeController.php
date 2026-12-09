<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }

            $profile = Profile::first();
            $experiences = Experience::orderBy('order', 'asc')->get();
            $education = Education::orderBy('order', 'asc')->get();
            $skills = Skill::orderBy('category', 'asc')->orderBy('order', 'asc')->get()->groupBy('category');

            if (!$profile) {
                throw new \Exception('No profile found in database');
            }
        } catch (\Exception $e) {
            // Fallback sample data for local preview when database connection or PDO driver is unavailable
            $profile = (object)[
                'name' => 'Alex Johnson',
                'headline' => 'Senior Full Stack Software Engineer & Cloud Architect',
                'bio' => 'Passionate and results-driven software engineer with over 8 years of experience designing, building, and scaling modern web applications and distributed systems. Expert in PHP, Laravel, TypeScript, React, and PostgreSQL.',
                'location' => 'San Francisco, CA',
                'email' => 'alex.johnson@example.com',
                'github' => 'https://github.com/alexjohnson',
                'linkedin' => 'https://linkedin.com/in/alexjohnson',
                'website' => 'https://alexjohnson.dev',
            ];

            $experiences = collect([
                (object)[
                    'job_title' => 'Lead Backend Engineer',
                    'company' => 'CloudScale Technologies',
                    'location' => 'San Francisco, CA',
                    'start_date' => '2022-03',
                    'end_date' => null,
                    'is_current' => true,
                    'description' => 'Architected and led the migration of monolithic microservices to a high-throughput event-driven architecture handling over 10M daily API requests.',
                ],
                (object)[
                    'job_title' => 'Senior Full Stack Developer',
                    'company' => 'Nexus Digital Solutions',
                    'location' => 'Austin, TX',
                    'start_date' => '2019-06',
                    'end_date' => '2022-02',
                    'is_current' => false,
                    'description' => 'Developed robust enterprise SaaS web applications using Laravel, Vue.js, and PostgreSQL. Integrated third-party payment gateways and automated CI/CD pipelines.',
                ],
            ]);

            $education = collect([
                (object)[
                    'degree' => 'Master of Science in Computer Science',
                    'institution' => 'Stanford University',
                    'field_of_study' => 'Distributed Systems & Artificial Intelligence',
                    'start_date' => '2015',
                    'end_date' => '2017',
                    'description' => 'Graduated with honors. Focus on distributed algorithms, database internals, and advanced software engineering.',
                ],
                (object)[
                    'degree' => 'Bachelor of Science in Software Engineering',
                    'institution' => 'UC Berkeley',
                    'field_of_study' => 'Software Engineering',
                    'start_date' => '2011',
                    'end_date' => '2015',
                    'description' => 'Dean’s Honor List. Active member of ACM programming team.',
                ],
            ]);

            $skills = collect([
                'Backend' => collect([
                    (object)['name' => 'PHP 8.x', 'proficiency' => 95],
                    (object)['name' => 'Laravel', 'proficiency' => 95],
                    (object)['name' => 'Node.js', 'proficiency' => 85],
                    (object)['name' => 'Python', 'proficiency' => 80],
                ]),
                'Frontend' => collect([
                    (object)['name' => 'TypeScript', 'proficiency' => 90],
                    (object)['name' => 'React & Next.js', 'proficiency' => 85],
                    (object)['name' => 'Tailwind CSS', 'proficiency' => 95],
                ]),
                'Database & DevOps' => collect([
                    (object)['name' => 'PostgreSQL', 'proficiency' => 90],
                    (object)['name' => 'Docker', 'proficiency' => 80],
                    (object)['name' => 'AWS', 'proficiency' => 85],
                ]),
            ]);
        }

        return view('welcome', compact('profile', 'experiences', 'education', 'skills'));
    }
}
