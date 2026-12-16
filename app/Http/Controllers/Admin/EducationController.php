<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationThesis;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = EducationThesis::orderBy('sort_order')->get();
        return view('admin.education.index', compact('educations'));
    }

    public function create()
    {
        return view('admin.education.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'institution' => 'required',
            'degree' => 'required',
            'graduation_date' => 'required',
        ]);

        EducationThesis::create($request->all());

        return redirect()->route('admin.education.index')->with('success', 'Education record added successfully.');
    }

    public function edit(EducationThesis $education)
    {
        return view('admin.education.edit', compact('education'));
    }

    public function update(Request $request, EducationThesis $education)
    {
        $request->validate([
            'institution' => 'required',
            'degree' => 'required',
            'graduation_date' => 'required',
        ]);

        $education->update($request->all());

        return redirect()->route('admin.education.index')->with('success', 'Education record updated successfully.');
    }

    public function destroy(EducationThesis $education)
    {
        $education->delete();
        return redirect()->route('admin.education.index')->with('success', 'Education record deleted successfully.');
    }
}
