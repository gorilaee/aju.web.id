<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $experienceCount = Experience::count();
        $educationCount = Education::count();
        $skillCount = Skill::count();

        return view('admin.dashboard', compact('profile', 'experienceCount', 'educationCount', 'skillCount'));
    }
}
