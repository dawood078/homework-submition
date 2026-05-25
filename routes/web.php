<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Student\HomeworkController as StudentHomeworkController;
use App\Http\Controllers\Student\SubmissionController as StudentSubmissionController;
use App\Http\Controllers\Teacher\HomeworkController as TeacherHomeworkController;
use App\Http\Controllers\Teacher\SubmissionController as TeacherSubmissionController;

Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        if ($role === 'admin') return redirect()->route('admin.students.index');
        if ($role === 'teacher') return redirect()->route('teacher.dashboard');
        return redirect()->route('student.dashboard');
    }
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Teacher Routes
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherHomeworkController::class, 'index'])->name('dashboard');
    Route::get('/homework/create', [TeacherHomeworkController::class, 'create'])->name('homework.create');
    Route::post('/homework', [TeacherHomeworkController::class, 'store'])->name('homework.store');
    
    Route::get('/homework/{homework}/submissions', [TeacherSubmissionController::class, 'index'])->name('homework.submissions');
    Route::get('/submissions/{submission}/grade', [TeacherSubmissionController::class, 'show'])->name('submissions.grade');
    Route::post('/submissions/{submission}/grade', [TeacherSubmissionController::class, 'update'])->name('submissions.update');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentHomeworkController::class, 'index'])->name('dashboard');
    Route::get('/homework/{homework}', [StudentHomeworkController::class, 'show'])->name('homework.show');
    Route::post('/homework/{homework}/submit', [StudentHomeworkController::class, 'submit'])->name('homework.submit');
    
    Route::get('/grades', [StudentSubmissionController::class, 'index'])->name('grades');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/students', [\App\Http\Controllers\AdminController::class, 'students'])->name('students.index');
    Route::get('/teachers', [\App\Http\Controllers\AdminController::class, 'teachers'])->name('teachers.index');
    
    Route::get('/users/create', [\App\Http\Controllers\AdminController::class, 'create'])->name('users.create');
    Route::post('/users', [\App\Http\Controllers\AdminController::class, 'store'])->name('users.store');
    
    Route::get('/users/{user}/edit', [\App\Http\Controllers\AdminController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [\App\Http\Controllers\AdminController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('users.destroy');
    
    Route::get('/years', [\App\Http\Controllers\Admin\AcademicYearController::class, 'index'])->name('years.index');
    Route::post('/years', [\App\Http\Controllers\Admin\AcademicYearController::class, 'store'])->name('years.store');
    Route::put('/years/{year}', [\App\Http\Controllers\Admin\AcademicYearController::class, 'update'])->name('years.update');
    Route::delete('/years/{year}', [\App\Http\Controllers\Admin\AcademicYearController::class, 'destroy'])->name('years.destroy');

    Route::post('/sections', [\App\Http\Controllers\Admin\SectionController::class, 'store'])->name('sections.store');
    Route::delete('/sections/{section}', [\App\Http\Controllers\Admin\SectionController::class, 'destroy'])->name('sections.destroy');
});
