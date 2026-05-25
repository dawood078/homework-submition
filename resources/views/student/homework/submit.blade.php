@extends('layouts.app')

@section('title', 'Submit Homework: ' . $homework->title)

@section('content')
<div style="display: flex; gap: 2rem;">
    <!-- Homework Details -->
    <div style="flex: 1;">
        <div class="card">
            <h3>Homework Details</h3>
            <p><strong>Subject:</strong> {{ $homework->subject }}</p>
            <p><strong>Deadline:</strong> 
                {{ $homework->deadline->format('M d, Y h:i A') }}
                @if(now()->gt($homework->deadline))
                    <span class="badge badge-late">Expired</span>
                @endif
            </p>
            <p><strong>Total Marks:</strong> {{ $homework->total_marks }}</p>
            
            <div style="margin-top: 1rem; padding: 1rem; background: var(--bg-color); border-radius: 0.375rem;">
                {{ $homework->description }}
            </div>
            
            @if($homework->attachment_path)
            <div style="margin-top: 1rem;">
                <a href="{{ asset('storage/' . $homework->attachment_path) }}" target="_blank" class="btn btn-sm" style="background: #10b981; color: white;">Download Attached PDF</a>
            </div>
            @endif
        </div>
    </div>

    <!-- Submission Form -->
    <div style="flex: 1;">
        <div class="card">
            <h3>Your Submission</h3>
            
            @if($submission)
                <div class="alert alert-success">
                    You have already submitted this homework.
                </div>
                <p><strong>Submitted At:</strong> {{ $submission->submitted_at->format('M d, Y h:i A') }}</p>
                <p><strong>Status:</strong> <span class="badge {{ $submission->status === 'graded' ? 'badge-graded' : 'badge-pending' }}">{{ ucfirst($submission->status) }}</span></p>
                <a href="{{ route('student.grades') }}" class="btn btn-primary" style="margin-top: 1rem;">View Grade & Feedback</a>
            @elseif(now()->gt($homework->deadline))
                <div class="alert alert-error">
                    The deadline for this homework has passed. You can no longer submit.
                </div>
            @else
                <form method="POST" action="{{ route('student.homework.submit', $homework->id) }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label for="file">Upload File (PDF, DOC, DOCX, TXT - Max 10MB)</label>
                        <input type="file" id="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.txt" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Additional Notes (Optional)</label>
                        <textarea id="notes" name="notes" class="form-control" rows="4">{{ old('notes') }}</textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit Homework</button>
                    <a href="{{ route('student.dashboard') }}" class="btn" style="background: var(--bg-color); color: var(--text-color); margin-left: 0.5rem;">Cancel</a>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
