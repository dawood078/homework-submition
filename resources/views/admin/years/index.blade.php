@extends('layouts.app')

@section('title', 'Manage Academic Years & Sections')

@section('content')
<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Add Year Form -->
    <div style="flex: 1; min-width: 300px;">
        <div class="card">
            <h3>Add Academic Year</h3>
            <form method="POST" action="{{ route('admin.years.store') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Year Name (e.g., 2023, 2024)</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Add Year</button>
            </form>
        </div>
    </div>

    <!-- Years List -->
    <div style="flex: 2; min-width: 400px;">
        <div class="card">
            <h3 style="margin-bottom: 1rem;">Existing Years & Sections</h3>
            @if($years->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @foreach($years as $year)
                    <div style="border: 1px solid #e2e8f0; border-radius: 0.375rem; padding: 1rem;">
                        <!-- Year Header -->
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.75rem; margin-bottom: 1rem;">
                            <!-- Edit Year Form -->
                            <form method="POST" action="{{ route('admin.years.update', $year->id) }}" style="display: flex; gap: 0.5rem; flex: 1;">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $year->name }}" class="form-control" style="padding: 0.25rem 0.5rem; font-weight: bold; width: 150px;" required>
                                <button type="submit" class="btn btn-sm" style="background: var(--bg-color); color: var(--text-color);">Update Name</button>
                            </form>
                            
                            <!-- Delete Year Form -->
                            <form method="POST" action="{{ route('admin.years.destroy', $year->id) }}" onsubmit="return confirm('Are you sure? This will delete the year and ALL associated sections.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete Year</button>
                            </form>
                        </div>
                        
                        <!-- Sections List -->
                        <div style="margin-bottom: 1rem;">
                            <strong style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem;">Sections:</strong>
                            @if($year->sections->count() > 0)
                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                    @foreach($year->sections as $section)
                                    <span style="background: var(--bg-color); padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                                        {{ $section->name }}
                                        <form method="POST" action="{{ route('admin.sections.destroy', $section->id) }}" onsubmit="return confirm('Delete section?');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 0; font-size: 1rem; line-height: 1;">&times;</button>
                                        </form>
                                    </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted" style="font-size: 0.875rem;">No sections added yet.</span>
                            @endif
                        </div>
                        
                        <!-- Add Section Form -->
                        <form method="POST" action="{{ route('admin.sections.store') }}" style="display: flex; gap: 0.5rem;">
                            @csrf
                            <input type="hidden" name="academic_year_id" value="{{ $year->id }}">
                            <input type="text" name="name" placeholder="New Section Name (e.g. A, B)" class="form-control" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;" required>
                            <button type="submit" class="btn btn-sm btn-primary">Add Section</button>
                        </form>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted">No academic years added yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
