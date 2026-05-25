<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::with('sections')->latest()->get();
        return view('admin.years.index', compact('years'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:academic_years'
        ]);

        AcademicYear::create(['name' => $request->name]);

        return back()->with('success', 'Academic Year added successfully.');
    }

    public function update(Request $request, AcademicYear $year)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:academic_years,name,' . $year->id
        ]);

        $year->update(['name' => $request->name]);

        return back()->with('success', 'Academic Year updated successfully.');
    }


    public function destroy(AcademicYear $year)
    {
        $year->delete();
        return back()->with('success', 'Academic Year deleted successfully.');
    }
}
