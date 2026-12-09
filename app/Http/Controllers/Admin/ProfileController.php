<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Support\PostgresQuery;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        try {
            $profile = Profile::first();
        } catch (\Exception $e) {
            $profile = PostgresQuery::first('profiles');
        }
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'headline' => ['required', 'string', 'max:255'],
            'bio' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'github' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'resume' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        if ($request->hasFile('resume')) {
            $path = $request->file('resume')->store('resumes', 'public');
            $validated['resume_path'] = $path;
        }

        unset($validated['resume']);

        try {
            $profile = Profile::first();
            if ($profile) {
                $profile->update($validated);
            } else {
                Profile::create($validated);
            }
        } catch (\Exception $e) {
            $existing = PostgresQuery::first('profiles');
            if ($existing) {
                PostgresQuery::update('profiles', $existing->id, $validated);
            } else {
                PostgresQuery::insert('profiles', $validated);
            }
        }

        return redirect()->route('admin.profile.edit')->with('success', 'Profile updated successfully.');
    }
}
