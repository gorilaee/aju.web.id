<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use App\Support\JsonDb;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $experiences = Experience::orderBy('order')->get();
        } catch (\Exception $e) {
            $experiences = JsonDb::all('experiences', 'order');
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

        $validated['is_current'] = $request->has('is_current');
        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            Experience::create($validated);
        } catch (\Exception $e) {
            JsonDb::create('experiences', $validated);
        }

        return redirect()->route('admin.experiences.index')->with('success', 'Experience added successfully.');
    }

    public function edit($id)
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $experience = Experience::findOrFail($id);
        } catch (\Exception $e) {
            $experience = JsonDb::find('experiences', $id);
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

        $validated['is_current'] = $request->has('is_current');
        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $experience = Experience::findOrFail($id);
            $experience->update($validated);
        } catch (\Exception $e) {
            JsonDb::update('experiences', $id, $validated);
        }

        return redirect()->route('admin.experiences.index')->with('success', 'Experience updated successfully.');
    }

    public function destroy($id)
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $experience = Experience::findOrFail($id);
            $experience->delete();
        } catch (\Exception $e) {
            JsonDb::delete('experiences', $id);
        }
        return redirect()->route('admin.experiences.index')->with('success', 'Experience deleted successfully.');
    }
}
