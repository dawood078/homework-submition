@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="margin: 0;">Assigned Homework</h2>
        <a href="{{ route('teacher.homework.create') }}" class="btn btn-primary">Create New Homework</a>
    </div>

    @if($homeworks->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Target</th>
                        <th>Subject</th>
                        <th>Deadline</th>
                        <th>Total Marks</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($homeworks as $homework)
                    <tr>
                        <td><strong>{{ $homework->title }}</strong></td>
                        <td>
                            <span class="badge" style="background: #e2e8f0; color: #1e293b;">
                                {{ $homework->academicYear->name ?? 'All' }} - {{ $homework->section->name ?? 'All' }}
                            </span>
                        </td>
                        <td>{{ $homework->subject }}</td>
                        <td>
                            @if(now()->gt($homework->deadline))
                                <span class="text-red">{{ $homework->deadline->format('M d, Y h:i A') }} (Expired)</span>
                            @else
                                {{ $homework->deadline->format('M d, Y h:i A') }}
                            @endif
                        </td>
                        <td>{{ $homework->total_marks }}</td>
                        <td>{{ $homework->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('teacher.homework.submissions', $homework->id) }}" class="btn btn-sm btn-primary">View Submissions</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted">You have not created any homework assignments yet.</p>
    @endif
</div>
@endsection
