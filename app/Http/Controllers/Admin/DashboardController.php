<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Support\JsonDb;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }

            $profile = Profile::first();
            $experienceCount = Experience::count();
            $educationCount = Education::count();
            $skillCount = Skill::count();
        } catch (\Exception $e) {
            $profile = JsonDb::first('profiles');
            $experienceCount = count(JsonDb::getTable('experiences'));
            $educationCount = count(JsonDb::getTable('educations'));
            $skillCount = count(JsonDb::getTable('skills'));
        }

        return view('admin.dashboard', compact('profile', 'experienceCount', 'educationCount', 'skillCount'));
    }
}
