@extends('layouts.app')

@section('title', 'Grade Submission')

@section('content')
<div style="display: flex; gap: 2rem;">
    <!-- Submission Details -->
    <div style="flex: 1;">
        <div class="card">
            <h3>Submission Details</h3>
            <p><strong>Student:</strong> {{ $submission->student->name }}</p>
            <p><strong>Submitted At:</strong> 
                {{ $submission->submitted_at->format('M d, Y h:i A') }}
                @if($submission->submitted_at->gt($submission->homework->deadline))
                    <span class="badge badge-late">Late</span>
                @endif
            </p>
            
            <div style="margin-top: 1.5rem;">
                <strong>Attached File:</strong>
                <div style="margin-top: 0.5rem;">
                    <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="btn btn-sm" style="background: #10b981; color: white;">Download File</a>
                </div>
            </div>

            @if($submission->notes)
            <div style="margin-top: 1.5rem;">
                <strong>Student Notes:</strong>
                <div style="margin-top: 0.5rem; padding: 1rem; background: var(--bg-color); border-radius: 0.375rem;">
                    {{ $submission->notes }}
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Grading Form -->
    <div style="flex: 1;">
        <div class="card">
            <h3>Provide Grade and Feedback</h3>
            <form method="POST" action="{{ route('teacher.submissions.update', $submission->id) }}">
                @csrf
                
                <div class="form-group">
                    <label for="marks">Marks (Out of {{ $submission->homework->total_marks }})</label>
                    <input type="number" id="marks" name="marks" class="form-control" min="0" max="{{ $submission->homework->total_marks }}" value="{{ old('marks', $submission->marks) }}" required>
                </div>
                
                <div class="form-group">
                    <label for="feedback">Teacher Feedback</label>
                    <textarea id="feedback" name="feedback" class="form-control" rows="5">{{ old('feedback', $submission->feedback) }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Save Grade</button>
                <a href="{{ route('teacher.homework.submissions', $submission->homework_id) }}" class="btn" style="background: var(--bg-color); color: var(--text-color); margin-left: 0.5rem;">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
