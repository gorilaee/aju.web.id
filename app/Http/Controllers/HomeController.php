<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Support\JsonDb;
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
            $profile = JsonDb::first('profiles');
            $experiences = JsonDb::all('experiences', 'order');
            $education = JsonDb::all('educations', 'order');
            $skills = JsonDb::all('skills', 'order')->groupBy('category');
        }

        return view('welcome', compact('profile', 'experiences', 'education', 'skills'));
    }
}
