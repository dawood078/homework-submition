@extends('layouts.app')

@section('title', 'Submissions for: ' . $homework->title)

@section('content')
<div class="card" style="margin-bottom: 2rem;">
    <h3>Homework Details</h3>
    <p><strong>Target Class:</strong> {{ $homework->academicYear->name ?? 'All' }} - {{ $homework->section->name ?? 'All' }}</p>
    <p><strong>Subject:</strong> {{ $homework->subject }}</p>
    <p><strong>Deadline:</strong> {{ $homework->deadline->format('M d, Y h:i A') }}</p>
    <p><strong>Total Marks:</strong> {{ $homework->total_marks }}</p>
    <div style="margin-top: 1rem; padding: 1rem; background: var(--bg-color); border-radius: 0.375rem;">
        {{ $homework->description }}
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="margin: 0;">Student Submissions ({{ $submissions->count() }})</h3>
        <a href="{{ route('teacher.dashboard') }}" class="btn btn-sm" style="background: var(--bg-color); color: var(--text-color);">Back to Dashboard</a>
    </div>

    @if($submissions->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Roll Number</th>
                        <th>Submitted At</th>
                        <th>Status</th>
                        <th>Marks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submissions as $submission)
                    <tr>
                        <td><strong>{{ $submission->student->name }}</strong></td>
                        <td>{{ $submission->student->roll_number ?? 'N/A' }}</td>
                        <td>
                            @if($submission->submitted_at->gt($homework->deadline))
                                <span class="text-red">{{ $submission->submitted_at->format('M d, Y h:i A') }} (Late)</span>
                            @else
                                {{ $submission->submitted_at->format('M d, Y h:i A') }}
                            @endif
                        </td>
                        <td>
                            @if($submission->status === 'graded')
                                <span class="badge badge-graded">Graded</span>
                            @else
                                <span class="badge badge-pending">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($submission->marks !== null)
                                {{ $submission->marks }} / {{ $homework->total_marks }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('teacher.submissions.grade', $submission->id) }}" class="btn btn-sm btn-primary">
                                {{ $submission->status === 'graded' ? 'Edit Grade' : 'Grade Now' }}
                            </a>
                            <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="btn btn-sm" style="background: #10b981; color: white;">Download File</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted">No submissions have been made for this homework yet.</p>
    @endif
</div>
@endsection
