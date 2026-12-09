<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Support\PostgresQuery;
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
            $profile = PostgresQuery::first('profiles');
            $experiences = PostgresQuery::select('experiences', [], 'order', 'asc');
            $education = PostgresQuery::select('educations', [], 'order', 'asc');
            $skills = PostgresQuery::select('skills', [], 'order', 'asc')->groupBy('category');
        }

        return view('welcome', compact('profile', 'experiences', 'education', 'skills'));
    }
}
