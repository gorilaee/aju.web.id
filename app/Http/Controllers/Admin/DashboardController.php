<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Support\PostgresQuery;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $profile = Profile::first();
            $experienceCount = Experience::count();
            $educationCount = Education::count();
            $skillCount = Skill::count();
        } catch (\Exception $e) {
            $profile = PostgresQuery::first('profiles');
            $experienceCount = PostgresQuery::count('experiences');
            $educationCount = PostgresQuery::count('educations');
            $skillCount = PostgresQuery::count('skills');
        }

        return view('admin.dashboard', compact('profile', 'experienceCount', 'educationCount', 'skillCount'));
    }
}
