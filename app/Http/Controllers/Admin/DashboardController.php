<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfileBio;
use App\Models\EducationThesis;
use App\Models\CareerExperience;
use App\Models\TechnicalSkill;
use App\Models\BlogPost;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = ProfileBio::first();
        $education = EducationThesis::first();
        $careerCount = CareerExperience::count();
        $skillCount = TechnicalSkill::count();
        $blogCount = BlogPost::count();

        return view('admin.dashboard', compact('profile', 'education', 'careerCount', 'skillCount', 'blogCount'));
    }
}
