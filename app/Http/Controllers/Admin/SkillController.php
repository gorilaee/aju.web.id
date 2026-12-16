<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TechnicalSkill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = TechnicalSkill::orderBy('sort_order')->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('admin.skills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required',
            'skills_list' => 'required',
        ]);

        TechnicalSkill::create($request->all());

        return redirect()->route('admin.skills.index')->with('success', 'Technical skill added successfully.');
    }

    public function edit(TechnicalSkill $skill)
    {
        return view('admin.skills.edit', compact('skill'));
    }

    public function update(Request $request, TechnicalSkill $skill)
    {
        $request->validate([
            'category' => 'required',
            'skills_list' => 'required',
        ]);

        $skill->update($request->all());

        return redirect()->route('admin.skills.index')->with('success', 'Technical skill updated successfully.');
    }

    public function destroy(TechnicalSkill $skill)
    {
        $skill->delete();
        return redirect()->route('admin.skills.index')->with('success', 'Technical skill deleted successfully.');
    }
}
