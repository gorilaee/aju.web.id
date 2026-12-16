<?php

use Illuminate\Support\Facades\Route;
use App\Models\ProfileBio;
use App\Models\EducationThesis;
use App\Models\CareerExperience;
use App\Models\Organization;
use App\Models\TechnicalSkill;
use App\Models\BlogPost;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\BlogController;

Route::get('/', function () {
    $profile = ProfileBio::first();
    $educations = EducationThesis::orderBy('sort_order')->get();
    $careers = CareerExperience::orderBy('sort_order')->get();
    $orgs = Organization::orderBy('sort_order')->get();
    $skills = TechnicalSkill::orderBy('sort_order')->get();
    $posts = BlogPost::where('is_published', true)->latest('published_at')->get();

    $timeline = collect();

    // Education (Multiple records)
    foreach ($educations as $education) {
        $sortYear = 2005;
        if (str_contains($education->graduation_date, '2003')) $sortYear = 2003;
        elseif (str_contains($education->graduation_date, '2005')) $sortYear = 2005;

        $timeline->push([
            'type' => 'education',
            'year_display' => $education->graduation_date,
            'sort_year' => $sortYear,
            'title' => $education->degree,
            'institution' => $education->institution . (isset($education->gpa) && $education->gpa ? ' (IPK: ' . $education->gpa . ')' : ''),
            'description' => 'Thesis/Project: ' . $education->thesis_title . ' — ' . $education->thesis_description,
            'icon' => '🎓',
        ]);
    }

    // Careers with precise chronological sort years
    foreach ($careers as $career) {
        $period = $career->period;
        $sortYear = 2008;

        if (str_contains($period, '2015') || str_contains($period, 'Present')) $sortYear = 2016;
        elseif (str_contains($period, '2012')) $sortYear = 2012;
        elseif (str_contains($period, '2009')) $sortYear = 2009;
        elseif (str_contains($period, '2007')) $sortYear = 2007;
        elseif (str_contains($period, '2005')) $sortYear = 2005;
        elseif (str_contains($period, '2004')) $sortYear = 2004;
        elseif (str_contains($period, '2003')) $sortYear = 2003;
        elseif (str_contains($period, '2002')) $sortYear = 2002;
        elseif (str_contains($period, '2001')) $sortYear = 2001;
        elseif (str_contains($period, '2000')) $sortYear = 2000;
        elseif (str_contains($period, '1998')) $sortYear = 1998;

        // Clean up year display to show only years or year ranges cleanly
        $cleanYear = $period;

        $timeline->push([
            'type' => 'career',
            'year_display' => $cleanYear,
            'sort_year' => $sortYear,
            'title' => $career->position,
            'institution' => $career->company,
            'description' => $career->responsibilities,
            'tools' => $career->tools,
            'icon' => str_contains(strtolower($career->company), 'avalanche') ? '⚡' :
                      (str_contains(strtolower($career->company), 'delivery') ? '🏍️' :
                      (str_contains(strtolower($career->company), 'shinra') ? '🏢' :
                      (str_contains(strtolower($career->company), 'nibelheim') ? '🏔️' : '⚙️'))),
        ]);
    }

    // Sort descending (newest/present at top, oldest at bottom)
    $timeline = $timeline->sortByDesc('sort_year');

    return view('preview', compact('profile', 'timeline', 'skills', 'posts'));
});

// Admin Authentication
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Protected Admin CMS Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Education CRUD (Multiple records)
    Route::resource('education', EducationController::class);

    // Career Experience CRUD
    Route::resource('careers', CareerController::class);

    // Technical Skills CRUD
    Route::resource('skills', SkillController::class);

    // Blog Posts CRUD
    Route::resource('blogs', BlogController::class);
});
