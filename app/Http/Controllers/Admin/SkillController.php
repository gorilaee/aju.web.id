<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Support\PostgresQuery;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        try {
            $skills = Skill::orderBy('category')->orderBy('order')->get();
        } catch (\Exception $e) {
            $skills = PostgresQuery::select('skills', [], 'order', 'asc');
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
            Skill::create($validated);
        } catch (\Exception $e) {
            PostgresQuery::insert('skills', $validated);
        }

        return redirect()->route('admin.skills.index')->with('success', 'Skill added successfully.');
    }

    public function edit($id)
    {
        try {
            $skill = Skill::findOrFail($id);
        } catch (\Exception $e) {
            $skill = PostgresQuery::find('skills', $id);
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
            $skill = Skill::findOrFail($id);
            $skill->update($validated);
        } catch (\Exception $e) {
            PostgresQuery::update('skills', $id, $validated);
        }

        return redirect()->route('admin.skills.index')->with('success', 'Skill updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $skill = Skill::findOrFail($id);
            $skill->delete();
        } catch (\Exception $e) {
            PostgresQuery::delete('skills', $id);
        }
        return redirect()->route('admin.skills.index')->with('success', 'Skill deleted successfully.');
    }
}
