@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="card">
    <h2 style="margin-bottom: 1.5rem;">Assigned Homework</h2>

    @if($homeworks->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Title</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($homeworks as $homework)
                    @php
                        $submission = $homework->submissions->first();
                    @endphp
                    <tr>
                        <td>{{ $homework->subject }}</td>
                        <td>
                            <strong>{{ $homework->title }}</strong>
                            @if($homework->attachment_path)
                                <br>
                                <a href="{{ asset('storage/' . $homework->attachment_path) }}" target="_blank" style="font-size: 0.75rem; color: #10b981; display: inline-flex; align-items: center; margin-top: 0.25rem;">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="margin-right: 0.25rem;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    Teacher's PDF
                                </a>
                            @endif
                        </td>
                        <td>
                            @if(now()->gt($homework->deadline))
                                <span class="text-red">{{ $homework->deadline->format('M d, Y h:i A') }} (Expired)</span>
                            @else
                                {{ $homework->deadline->format('M d, Y h:i A') }}
                            @endif
                        </td>
                        <td>
                            @if($submission)
                                <span class="badge badge-graded">Submitted</span>
                            @elseif(now()->gt($homework->deadline))
                                <span class="badge badge-late">Missing</span>
                            @else
                                <span class="badge badge-pending">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($submission)
                                <a href="{{ route('student.grades') }}" class="btn btn-sm" style="background: var(--bg-color); color: var(--text-color);">View Submission</a>
                            @else
                                <a href="{{ route('student.homework.show', $homework->id) }}" class="btn btn-sm btn-primary">
                                    {{ now()->gt($homework->deadline) ? 'View Details' : 'Submit Now' }}
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted">You have no assigned homework yet.</p>
    @endif
</div>
@endsection
