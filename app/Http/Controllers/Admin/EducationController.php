<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Support\JsonDb;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $educations = Education::orderBy('order')->get();
        } catch (\Exception $e) {
            $educations = JsonDb::all('educations', 'order');
        }
        return view('admin.educations.index', compact('educations'));
    }

    public function create()
    {
        return view('admin.educations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'degree' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'field_of_study' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'string', 'max:20'],
            'end_date' => ['nullable', 'string', 'max:20'],
            'description' => ['required', 'string'],
            'order' => ['integer'],
        ]);

        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            Education::create($validated);
        } catch (\Exception $e) {
            JsonDb::create('educations', $validated);
        }

        return redirect()->route('admin.educations.index')->with('success', 'Education added successfully.');
    }

    public function edit($id)
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $education = Education::findOrFail($id);
        } catch (\Exception $e) {
            $education = JsonDb::find('educations', $id);
        }
        return view('admin.educations.edit', compact('education'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'degree' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'field_of_study' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'string', 'max:20'],
            'end_date' => ['nullable', 'string', 'max:20'],
            'description' => ['required', 'string'],
            'order' => ['integer'],
        ]);

        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $education = Education::findOrFail($id);
            $education->update($validated);
        } catch (\Exception $e) {
            JsonDb::update('educations', $id, $validated);
        }

        return redirect()->route('admin.educations.index')->with('success', 'Education updated successfully.');
    }

    public function destroy($id)
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $education = Education::findOrFail($id);
            $education->delete();
        } catch (\Exception $e) {
            JsonDb::delete('educations', $id);
        }
        return redirect()->route('admin.educations.index')->with('success', 'Education deleted successfully.');
    }
}
