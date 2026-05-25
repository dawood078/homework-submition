<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

class AdminController extends Controller
{
    public function students()
    {
        $students = User::where('role', 'student')->latest()->get();
        return view('admin.students.index', compact('students'));
    }

    public function teachers()
    {
        $teachers = User::where('role', 'teacher')->latest()->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        $years = \App\Models\AcademicYear::with('sections')->latest()->get();
        return view('admin.users.create', compact('years'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:student,teacher',
            'academic_year_id' => 'nullable|required_if:role,student|exists:academic_years,id',
            'section_id' => 'nullable|required_if:role,student|exists:sections,id',
            'roll_number' => 'nullable|required_if:role,student|string|max:255',
            'teacher_id_number' => 'nullable|required_if:role,teacher|string|max:255',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $request->role,
            'academic_year_id' => $request->role === 'student' ? $request->academic_year_id : null,
            'section_id' => $request->role === 'student' ? $request->section_id : null,
            'roll_number' => $request->role === 'student' ? $request->roll_number : null,
            'teacher_id_number' => $request->role === 'teacher' ? $request->teacher_id_number : null,
        ]);

        $redirectRoute = $request->role === 'student' ? 'admin.students.index' : 'admin.teachers.index';
        return redirect()->route($redirectRoute)->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $years = \App\Models\AcademicYear::with('sections')->latest()->get();
        return view('admin.users.edit', compact('user', 'years'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'academic_year_id' => 'nullable|required_if:role,student|exists:academic_years,id',
            'section_id' => 'nullable|required_if:role,student|exists:sections,id',
            'roll_number' => 'nullable|required_if:role,student|string|max:255',
            'teacher_id_number' => 'nullable|required_if:role,teacher|string|max:255',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'academic_year_id' => $user->role === 'student' ? $request->academic_year_id : null,
            'section_id' => $user->role === 'student' ? $request->section_id : null,
            'roll_number' => $user->role === 'student' ? $request->roll_number : null,
            'teacher_id_number' => $user->role === 'teacher' ? $request->teacher_id_number : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->update($data);

        $redirectRoute = $user->role === 'student' ? 'admin.students.index' : 'admin.teachers.index';
        return redirect()->route($redirectRoute)->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }
}
