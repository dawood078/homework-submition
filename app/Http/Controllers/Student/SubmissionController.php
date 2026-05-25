<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function index()
    {
        $submissions = Submission::where('student_id', Auth::id())
            ->with('homework')
            ->latest()
            ->get();
            
        return view('student.grades', compact('submissions'));
    }
}
