<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Homework;
use App\Models\Submission;

class SubmissionController extends Controller
{
    public function index(Homework $homework)
    {
        // Ensure this homework belongs to the authenticated teacher
        if ($homework->teacher_id !== auth()->id()) {
            abort(403);
        }

        $submissions = $homework->submissions()->with('student')->get();
        return view('teacher.homework.submissions', compact('homework', 'submissions'));
    }

    public function show(Submission $submission)
    {
        // Ensure this submission belongs to a homework created by this teacher
        if ($submission->homework->teacher_id !== auth()->id()) {
            abort(403);
        }

        return view('teacher.homework.grade', compact('submission'));
    }

    public function update(Request $request, Submission $submission)
    {
        if ($submission->homework->teacher_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'marks' => 'required|integer|min:0|max:' . $submission->homework->total_marks,
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'marks' => $request->marks,
            'feedback' => $request->feedback,
            'status' => 'graded'
        ]);

        return redirect()->route('teacher.homework.submissions', $submission->homework_id)
            ->with('success', 'Submission graded successfully.');
    }
}
