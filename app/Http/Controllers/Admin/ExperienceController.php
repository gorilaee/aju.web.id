<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use App\Support\PostgresQuery;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        try {
            $experiences = Experience::orderBy('order')->get();
        } catch (\Exception $e) {
            $experiences = PostgresQuery::select('experiences', [], 'order', 'asc');
        }
        return view('admin.experiences.index', compact('experiences'));
    }

    public function create()
    {
        return view('admin.experiences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_title' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'string', 'max:20'],
            'end_date' => ['nullable', 'string', 'max:20'],
            'is_current' => ['boolean'],
            'description' => ['required', 'string'],
            'order' => ['integer'],
        ]);

        $validated['is_current'] = $request->has('is_current') ? 'true' : 'false';
        if ($request->has('is_current')) {
            $validated['end_date'] = null;
        }

        try {
            Experience::create($validated);
        } catch (\Exception $e) {
            PostgresQuery::insert('experiences', $validated);
        }

        return redirect()->route('admin.experiences.index')->with('success', 'Experience added successfully.');
    }

    public function edit($id)
    {
        try {
            $experience = Experience::findOrFail($id);
        } catch (\Exception $e) {
            $experience = PostgresQuery::find('experiences', $id);
        }
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'job_title' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'string', 'max:20'],
            'end_date' => ['nullable', 'string', 'max:20'],
            'is_current' => ['boolean'],
            'description' => ['required', 'string'],
            'order' => ['integer'],
        ]);

        $validated['is_current'] = $request->has('is_current') ? 'true' : 'false';
        if ($request->has('is_current')) {
            $validated['end_date'] = null;
        }

        try {
            $experience = Experience::findOrFail($id);
            $experience->update($validated);
        } catch (\Exception $e) {
            PostgresQuery::update('experiences', $id, $validated);
        }

        return redirect()->route('admin.experiences.index')->with('success', 'Experience updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $experience = Experience::findOrFail($id);
            $experience->delete();
        } catch (\Exception $e) {
            PostgresQuery::delete('experiences', $id);
        }
        return redirect()->route('admin.experiences.index')->with('success', 'Experience deleted successfully.');
    }
}
