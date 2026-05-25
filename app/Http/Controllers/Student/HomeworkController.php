<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Homework;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

class HomeworkController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $homeworks = Homework::where('academic_year_id', $user->academic_year_id)
            ->where('section_id', $user->section_id)
            ->with(['submissions' => function($query) {
                $query->where('student_id', Auth::id());
            }])->latest()->get();

        return view('student.dashboard', compact('homeworks'));
    }

    public function show(Homework $homework)
    {
        $submission = $homework->submissions()->where('student_id', Auth::id())->first();
        return view('student.homework.submit', compact('homework', 'submission'));
    }

    public function submit(Request $request, Homework $homework)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,txt|max:10240', // 10MB
            'notes' => 'nullable|string',
        ]);

        if (now()->gt($homework->deadline)) {
            return back()->with('error', 'Deadline has passed.');
        }

        $existingSubmission = $homework->submissions()->where('student_id', Auth::id())->first();
        if ($existingSubmission) {
            return back()->with('error', 'You have already submitted this homework.');
        }

        $path = $request->file('file')->store('submissions', 'public');

        Submission::create([
            'homework_id' => $homework->id,
            'student_id' => Auth::id(),
            'file_path' => $path,
            'notes' => $request->notes,
            'submitted_at' => now(),
            'status' => 'pending'
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Homework submitted successfully.');
    }
}
