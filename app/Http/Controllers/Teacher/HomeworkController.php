<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Homework;
use Illuminate\Support\Facades\Auth;

class HomeworkController extends Controller
{
    public function index()
    {
        $homeworks = Homework::where('teacher_id', Auth::id())->latest()->get();
        return view('teacher.dashboard', compact('homeworks'));
    }

    public function create()
    {
        $years = \App\Models\AcademicYear::with('sections')->latest()->get();
        return view('teacher.homework.create', compact('years'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'academic_year_id' => 'required|exists:academic_years,id',
            'section_id' => 'required|exists:sections,id',
            'description' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf|max:10240', // PDF up to 10MB
            'deadline' => 'required|date|after:today',
            'total_marks' => 'required|integer|min:1',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('homework_attachments', 'public');
        }

        Homework::create([
            'teacher_id' => Auth::id(),
            'title' => $request->title,
            'subject' => $request->subject,
            'academic_year_id' => $request->academic_year_id,
            'section_id' => $request->section_id,
            'description' => $request->description,
            'attachment_path' => $attachmentPath,
            'deadline' => $request->deadline,
            'total_marks' => $request->total_marks,
        ]);

        return redirect()->route('teacher.dashboard')->with('success', 'Homework created successfully.');
    }
}
