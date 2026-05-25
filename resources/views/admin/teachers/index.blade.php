@extends('layouts.app')

@section('title', 'Manage Teachers')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="margin: 0;">Registered Teachers</h2>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Create New User</a>
    </div>

    @if($teachers->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Teacher ID</th>
                        <th>Joined At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td><strong>{{ $teacher->name }}</strong></td>
                        <td>{{ $teacher->email }}</td>
                        <td>{{ $teacher->teacher_id_number ?? 'N/A' }}</td>
                        <td>{{ $teacher->created_at->format('M d, Y') }}</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.users.edit', $teacher->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $teacher->id) }}" onsubmit="return confirm('Are you sure you want to delete this teacher?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted">No teachers registered yet.</p>
    @endif
</div>
@endsection
