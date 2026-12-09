<?php

namespace App\Support;

class JsonDb
{
    public static function all($table, $orderBy = null, $direction = 'asc')
    {
        $items = self::getTable($table);
        if ($orderBy) {
            usort($items, function ($a, $b) use ($orderBy, $direction) {
                $valA = $a[$orderBy] ?? 0;
                $valB = $b[$orderBy] ?? 0;
                if ($valA == $valB) return 0;
                return ($direction === 'asc') ? ($valA < $valB ? -1 : 1) : ($valA > $valB ? -1 : 1);
            });
        }
        return collect($items)->map(fn ($item) => (object)$item);
    }

    public static function first($table)
    {
        $items = self::getTable($table);
        return count($items) > 0 ? (object)$items[0] : null;
    }

    public static function find($table, $id)
    {
        $items = self::getTable($table);
        foreach ($items as $item) {
            if (($item['id'] ?? null) == $id) {
                return (object)$item;
            }
        }
        return null;
    }

    public static function create($table, array $data)
    {
        $items = self::getTable($table);
        $newId = 1;
        if (count($items) > 0) {
            $ids = array_column($items, 'id');
            $newId = max(array_map('intval', $ids)) + 1;
        }
        $data['id'] = $newId;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $items[] = $data;
        self::saveTable($table, $items);
        return (object)$data;
    }

    public static function update($table, $id, array $data)
    {
        $items = self::getTable($table);
        $updated = false;
        foreach ($items as &$item) {
            if (($item['id'] ?? null) == $id) {
                $item = array_merge($item, $data);
                $item['updated_at'] = date('Y-m-d H:i:s');
                $updated = (object)$item;
                break;
            }
        }
        unset($item);
        if ($updated) {
            self::saveTable($table, $items);
        }
        return $updated;
    }

    public static function delete($table, $id)
    {
        $items = self::getTable($table);
        $items = array_values(array_filter($items, fn ($item) => ($item['id'] ?? null) != $id));
        self::saveTable($table, $items);
        return true;
    }

    public static function getTable($table)
    {
        $path = storage_path("app/db/{$table}.json");
        if (!file_exists($path)) {
            $default = self::getDefaultSeed($table);
            self::saveTable($table, $default);
            return $default;
        }
        $content = file_get_contents($path);
        return json_decode($content, true) ?? [];
    }

    public static function saveTable($table, $data)
    {
        $path = storage_path("app/db/{$table}.json");
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
    }

    protected static function getDefaultSeed($table)
    {
        match ($table) {
            'users' => [
                [
                    'id' => 1,
                    'name' => 'Admin User',
                    'email' => 'admin@example.com',
                    'password' => '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
                ]
            ],
            'profiles' => [
                [
                    'id' => 1,
                    'name' => 'Alex Johnson',
                    'headline' => 'Senior Full Stack Software Engineer & Cloud Architect',
                    'bio' => 'Passionate and results-driven software engineer with over 8 years of experience designing, building, and scaling modern web applications and distributed systems.',
                    'location' => 'San Francisco, CA',
                    'email' => 'alex.johnson@example.com',
                    'phone' => '+1 (555) 234-5678',
                    'github' => 'https://github.com/alexjohnson',
                    'linkedin' => 'https://linkedin.com/in/alexjohnson',
                    'website' => 'https://alexjohnson.dev',
                    'resume_path' => 'resumes/sample.pdf',
                ]
            ],
            'experiences' => [
                [
                    'id' => 1,
                    'job_title' => 'Lead Backend Engineer',
                    'company' => 'CloudScale Technologies',
                    'location' => 'San Francisco, CA',
                    'start_date' => '2022-03',
                    'end_date' => null,
                    'is_current' => true,
                    'description' => 'Architected and led the migration of monolithic microservices to a high-throughput event-driven Kubernetes architecture.',
                    'order' => 1,
                ],
                [
                    'id' => 2,
                    'job_title' => 'Senior Full Stack Developer',
                    'company' => 'Nexus Digital Solutions',
                    'location' => 'Austin, TX',
                    'start_date' => '2019-06',
                    'end_date' => '2022-02',
                    'is_current' => false,
                    'description' => 'Developed high-performance web applications using Laravel, Vue.js, and PostgreSQL.',
                    'order' => 2,
                ]
            ],
            'educations' => [
                [
                    'id' => 1,
                    'degree' => 'Master of Science in Computer Science',
                    'institution' => 'Stanford University',
                    'field_of_study' => 'Distributed Systems',
                    'start_date' => '2015',
                    'end_date' => '2017',
                    'description' => 'Graduated with honors. Focus on distributed databases, fault tolerance, and network security.',
                    'order' => 1,
                ],
                [
                    'id' => 2,
                    'degree' => 'Bachelor of Science in Software Engineering',
                    'institution' => 'UC Berkeley',
                    'field_of_study' => 'Software Engineering',
                    'start_date' => '2011',
                    'end_date' => '2015',
                    'description' => 'Dean\'s Honor List. Lead developer for university open-source club.',
                    'order' => 2,
                ]
            ],
            'skills' => [
                ['id' => 1, 'name' => 'PHP 8.x', 'category' => 'Backend', 'proficiency' => 95, 'order' => 1],
                ['id' => 2, 'name' => 'Laravel', 'category' => 'Backend', 'proficiency' => 95, 'order' => 2],
                ['id' => 3, 'name' => 'TypeScript', 'category' => 'Frontend', 'proficiency' => 90, 'order' => 1],
                ['id' => 4, 'name' => 'React / Vue', 'category' => 'Frontend', 'proficiency' => 90, 'order' => 2],
                ['id' => 5, 'name' => 'PostgreSQL', 'category' => 'Database & DevOps', 'proficiency' => 90, 'order' => 1],
                ['id' => 6, 'name' => 'Docker & Kubernetes', 'category' => 'Database & DevOps', 'proficiency' => 85, 'order' => 2],
            ],
            default => [],
        };
    }
}
