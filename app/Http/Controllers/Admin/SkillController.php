<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Support\JsonDb;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $skills = Skill::orderBy('category')->orderBy('order')->get();
        } catch (\Exception $e) {
            $skills = JsonDb::all('skills', 'order');
        }
        return view('admin.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('admin.skills.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'proficiency' => ['required', 'integer', 'min:0', 'max:100'],
            'order' => ['integer'],
        ]);

        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            Skill::create($validated);
        } catch (\Exception $e) {
            JsonDb::create('skills', $validated);
        }

        return redirect()->route('admin.skills.index')->with('success', 'Skill added successfully.');
    }

    public function edit($id)
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $skill = Skill::findOrFail($id);
        } catch (\Exception $e) {
            $skill = JsonDb::find('skills', $id);
        }
        return view('admin.skills.edit', compact('skill'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'proficiency' => ['required', 'integer', 'min:0', 'max:100'],
            'order' => ['integer'],
        ]);

        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $skill = Skill::findOrFail($id);
            $skill->update($validated);
        } catch (\Exception $e) {
            JsonDb::update('skills', $id, $validated);
        }

        return redirect()->route('admin.skills.index')->with('success', 'Skill updated successfully.');
    }

    public function destroy($id)
    {
        try {
            if (!extension_loaded('pdo') || count(\PDO::getAvailableDrivers()) === 0) {
                throw new \Exception('No PDO drivers available');
            }
            $skill = Skill::findOrFail($id);
            $skill->delete();
        } catch (\Exception $e) {
            JsonDb::delete('skills', $id);
        }
        return redirect()->route('admin.skills.index')->with('success', 'Skill deleted successfully.');
    }
}
