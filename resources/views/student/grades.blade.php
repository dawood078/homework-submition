@extends('layouts.app')

@section('title', 'My Grades')

@section('content')
<div class="card">
    <h2 style="margin-bottom: 1.5rem;">My Submissions & Grades</h2>

    @if($submissions->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Homework Title</th>
                        <th>Subject</th>
                        <th>Submitted At</th>
                        <th>Status</th>
                        <th>Marks</th>
                        <th>Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submissions as $submission)
                    <tr>
                        <td>
                            <strong>{{ $submission->homework->title }}</strong>
                            @if($submission->homework->attachment_path)
                                <br>
                                <a href="{{ asset('storage/' . $submission->homework->attachment_path) }}" target="_blank" style="font-size: 0.75rem; color: #10b981; display: inline-flex; align-items: center; margin-top: 0.25rem;">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="margin-right: 0.25rem;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    Teacher's PDF
                                </a>
                            @endif
                        </td>
                        <td>{{ $submission->homework->subject }}</td>
                        <td>
                            @if($submission->submitted_at->gt($submission->homework->deadline))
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
                                <strong>{{ $submission->marks }}</strong> / {{ $submission->homework->total_marks }}
                            @else
                                <span class="text-muted">Not graded</span>
                            @endif
                        </td>
                        <td>
                            @if($submission->feedback)
                                <div style="font-size: 0.875rem; max-width: 250px;">
                                    {{ Str::limit($submission->feedback, 100) }}
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted">You have not submitted any homework yet.</p>
    @endif
</div>
@endsection
