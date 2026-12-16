<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerExperience;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        $careers = CareerExperience::orderBy('sort_order')->get();
        return view('admin.careers.index', compact('careers'));
    }

    public function create()
    {
        return view('admin.careers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company' => 'required',
            'position' => 'required',
            'period' => 'required',
        ]);

        CareerExperience::create($request->all());

        return redirect()->route('admin.careers.index')->with('success', 'Career experience added successfully.');
    }

    public function edit(CareerExperience $career)
    {
        return view('admin.careers.edit', compact('career'));
    }

    public function update(Request $request, CareerExperience $career)
    {
        $request->validate([
            'company' => 'required',
            'position' => 'required',
            'period' => 'required',
        ]);

        $career->update($request->all());

        return redirect()->route('admin.careers.index')->with('success', 'Career experience updated successfully.');
    }

    public function destroy(CareerExperience $career)
    {
        $career->delete();
        return redirect()->route('admin.careers.index')->with('success', 'Career experience deleted successfully.');
    }
}
