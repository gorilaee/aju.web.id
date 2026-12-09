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
            $profile = Profile::first();
            $experiences = Experience::orderBy('order', 'asc')->get();
            $education = Education::orderBy('order', 'asc')->get();
            $skills = Skill::orderBy('category', 'asc')->orderBy('order', 'asc')->get()->groupBy('category');
        } catch (\Exception $e) {
            $profile = null;
            $experiences = collect();
            $education = collect();
            $skills = collect();
        }

        return view('welcome', compact('profile', 'experiences', 'education', 'skills'));
    }
}
