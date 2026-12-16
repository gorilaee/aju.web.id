<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ProfileBio;
use App\Models\EducationThesis;
use App\Models\CareerExperience;
use App\Models\Organization;
use App\Models\TechnicalSkill;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@aju.web.id'],
            [
                'name' => 'Cloud Strife',
                'password' => Hash::make('password123'),
            ]
        );

        // Profile Bio (Mockup: Cloud Strife from Final Fantasy VII)
        ProfileBio::updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'Cloud Strife',
                'birth_info' => 'Nibelheim, 11 August',
                'address' => 'Sector 7 Slums, Edge, Midgard',
                'phone' => '+62 811-SOLDIER-77',
                'email' => 'cloud.strife@mako-delivery.net',
                'summary' => 'Elite Mercenary and former SOLDIER 1st Class with extensive hands-on experience in high-stakes combat operations, tactical swordplay, reactor infiltration, and anti-corporate resistance leadership. Specialized in Mako energy kinetics, heavy asset handling, and crisis management.'
            ]
        );

        // Education & Thesis (Multiple records)
        $educations = [
            [
                'institution' => 'Shinra Academy of Science & Technology, Midgard',
                'degree' => 'Advanced Mako Energy Engineering & Combat Physics',
                'graduation_date' => 'August 2005',
                'gpa' => '3.85',
                'thesis_title' => 'Efficiency Analysis of Mako Reactor Energy Extraction via High-Density Buster Blade Kinetics',
                'thesis_description' => 'Investigating energy flow optimization and material stress thresholds when channeling raw Mako energy through reinforced steel alloys.',
                'sort_order' => 1,
            ],
            [
                'institution' => 'Nibelheim Technical Institute',
                'degree' => 'Diploma in Basic Mechanics & Metallurgy',
                'graduation_date' => 'June 2003',
                'gpa' => '3.75',
                'thesis_title' => 'Alloy Hardening Techniques for Mountain Terrain Equipment',
                'thesis_description' => 'Studying durability and heat treatment methods for climbing and survival gear under harsh alpine conditions.',
                'sort_order' => 2,
            ],
        ];

        foreach ($educations as $edu) {
            EducationThesis::updateOrCreate(['degree' => $edu['degree']], $edu);
        }

        // Career Experiences (11 Mockup Roles)
        $careers = [
            [
                'company' => 'AVALANCHE Resistance Unit',
                'position' => '2015 – Present (Lead Tactical Operative & Reactor Sabotage Specialist)',
                'period' => '2015–Present',
                'responsibilities' => 'Lead infiltration teams on Mako reactor sabotage missions, execute anti-Shinra tactical operations, manage guerrilla defense strategies in Sector 7 and Edge. All operations under encrypted comms on decentralized networks.',
                'tools' => 'Buster Blade, Materia (Fire, Thunder, Healing), Hardy-Daytona, Encrypted Comms',
                'sort_order' => 1,
            ],
            [
                'company' => 'Strife Delivery Service',
                'position' => '2012 – 2015 (Founder & Lead Logistics Courier)',
                'period' => '2012–2015',
                'responsibilities' => 'Established and operated a high-speed express delivery service across post-meteor Midgard and surrounding regions. Handled fragile cargo, high-priority documents, and emergency supplies under extreme time constraints.',
                'tools' => 'Hardy-Daytona Motorcycle, GPS Satellite Tracker, Cargo Panniers, First Aid Kit',
                'sort_order' => 2,
            ],
            [
                'company' => 'Shinra Electric Power Company',
                'position' => '2009 – 2011 (SOLDIER 1st Class — Elite Security Operative)',
                'period' => '2009–2011',
                'responsibilities' => 'Executed top-secret counter-insurgency missions, guarded Mako reactors, neutralized bioweapon anomalies (WEAPONs), and deployed advanced combat maneuvers infused with concentrated Mako energy.',
                'tools' => 'Fusion Sword, Enhanced Mako Infusion, SOLDIER Battle Uniform, Infrared Goggles',
                'sort_order' => 3,
            ],
            [
                'company' => 'Shinra Electric Power Company',
                'position' => '2007 – 2009 (SOLDIER 2nd Class — Advanced Combat Specialist)',
                'period' => '2007–2009',
                'responsibilities' => 'Conducted regional security patrols, reinforced military installations across Kalm and Junon, trained incoming recruits in standard sword combat and tactical evasion.',
                'tools' => 'Standard Broadsword, Tactical Armor, Standard Issue Materia',
                'sort_order' => 4,
            ],
            [
                'company' => 'Shinra Electric Power Company',
                'position' => '2005 – 2007 (SOLDIER 3rd Class — Infantry Recruit)',
                'period' => '2005–2007',
                'responsibilities' => 'Completed rigorous physical conditioning, basic infantry firearm handling, defensive formation drills, and introductory Mako physiology safety seminars.',
                'tools' => 'Assault Rifle, Combat Helmet, Standard Grenades',
                'sort_order' => 5,
            ],
            [
                'company' => 'Nibelheim Science & Research Center',
                'position' => '2004 – 2005 (Laboratory Assistant & Equipment Handler)',
                'period' => '2004–2005',
                'responsibilities' => 'Managed sample containment units, calibrated spectrographs, and assisted senior researchers with specimen logging in the Mount Nibel reactor facility.',
                'tools' => 'Microscope, Geiger Counter, Cryogenic Flasks, Lab Notebook',
                'sort_order' => 6,
            ],
            [
                'company' => 'Nibelheim Local Militia',
                'position' => '2003 – 2004 (Junior Defense Scout)',
                'period' => '2003–2004',
                'responsibilities' => 'Patrolled perimeter mountain trails, monitored local wildlife migration patterns, and maintained community radio equipment.',
                'tools' => 'Hunting Rifle, Binoculars, Short Sword, Two-Way Radio',
                'sort_order' => 7,
            ],
            [
                'company' => 'Midgard Logistics & Transport Guild',
                'position' => '2002 – 2003 (Junior Cargo Sorter)',
                'period' => '2002–2003',
                'responsibilities' => 'Sorted incoming plate-level freight manifests, loaded pneumatic cargo pods, and logged inventory discrepancies.',
                'tools' => 'Barcode Scanner, Manifest Ledger, Hydraulic Lift',
                'sort_order' => 8,
            ],
            [
                'company' => 'Sector 5 Slums Community Workshop',
                'position' => '2001 – 2002 (Mechanical Apprentice)',
                'period' => '2001–2002',
                'responsibilities' => 'Assisted in repairing pneumatic water pumps, welded scrap metal frames, and maintained generator turbines for local tavern and clinic.',
                'tools' => 'Welding Torch, Wrench Set, Multimeter, Scrap Metal',
                'sort_order' => 9,
            ],
            [
                'company' => 'Nibelheim Mountaineering Club',
                'position' => '2000 – 2001 (Trail Guide & Safety Lead)',
                'period' => '2000–2001',
                'responsibilities' => 'Guided travelers across treacherous mountain passes, established emergency rope lines, and monitored weather conditions.',
                'tools' => 'Climbing Harness, Ice Axe, Flare Gun, Compass',
                'sort_order' => 10,
            ],
            [
                'company' => 'Shinra Academy Student Union',
                'position' => '1998 – 2000 (Tech Support & Lab Coordinator)',
                'period' => '1998–2000',
                'responsibilities' => 'Managed student computer terminals, assisted professors with projector setups, and organized annual science fair exhibitions.',
                'tools' => 'Terminal Emulator, Patch Cables, Soldering Iron',
                'sort_order' => 11,
            ],
        ];

        foreach ($careers as $career) {
            CareerExperience::updateOrCreate(['company' => $career['company'], 'period' => $career['period']], $career);
        }

        // Technical Skills
        $skills = [
            [
                'category' => 'Combat & Weaponry',
                'skills_list' => 'Buster Blade Mastery, Omnislash Execution, Limit Break Optimization, Heavy Asset Handling',
                'sort_order' => 1,
            ],
            [
                'category' => 'Magic & Materia',
                'skills_list' => 'Fire, Ice, Lightning, Healing, Revive, Summoning (Bahamut, Odin)',
                'sort_order' => 2,
            ],
            [
                'category' => 'Logistics & Transport',
                'skills_list' => 'Hardy-Daytona Maintenance, High-Speed Navigation, Emergency Courier Operations',
                'sort_order' => 3,
            ],
            [
                'category' => 'Tactical & Strategy',
                'skills_list' => 'Reactor Infiltration, Guerrilla Warfare, Anti-Corporate Resistance, Crisis Leadership',
                'sort_order' => 4,
            ],
            [
                'category' => 'Engineering & Physics',
                'skills_list' => 'Mako Energy Kinetics, Material Stress Analysis, Combat Physics, Pneumatic Repairs',
                'sort_order' => 5,
            ],
        ];

        foreach ($skills as $skill) {
            TechnicalSkill::updateOrCreate(['category' => $skill['category']], $skill);
        }

        // Blog Posts
        $posts = [
            [
                'title' => 'Why Buster Blade Maintenance is Crucial for Long-Term Mercenary Work',
                'slug' => 'buster-blade-maintenance',
                'excerpt' => 'Tips on whetstone selection, rust prevention after rain in Sector 7, and balancing weight distribution.',
                'content' => 'Many young mercenaries make the mistake of neglecting their blade after a heavy skirmish in the slums. Between blood splatter, acidic Mako residue, and general wear from blocking gunshots, a Buster Blade requires meticulous care. Always use a dual-grit whetstone and apply synthetic anti-corrosive oil weekly.',
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Reflections on Life in Sector 7 Slums vs Midgard Upper Plate',
                'slug' => 'sector-7-vs-upper-plate',
                'excerpt' => 'A look at urban inequality, sunlight deprivation, and the resilience of community life under the plates.',
                'content' => 'Living under the shadow of the Upper Plate gives you a unique perspective on corporate governance. While the upper plate citizens enjoy artificial sunlight and automated comforts, the slums thrive on genuine human connection, homemade stews at Seventh Heaven, and unyielding solidarity.',
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
