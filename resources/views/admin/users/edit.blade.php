@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Role</label>
            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled style="background-color: #f1f5f9; color: #64748b; cursor: not-allowed;">
            <input type="hidden" id="role" name="role" value="{{ $user->role }}">
        </div>

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password (Leave blank to keep current)</label>
            <input type="password" id="password" name="password" class="form-control">
        </div>

        <!-- Student Fields -->
        <div id="student_fields" style="display: {{ $user->role === 'student' ? 'block' : 'none' }}; padding: 1rem; background: var(--bg-color); border-radius: 0.375rem; margin-bottom: 1.25rem;">
            <h4 style="margin-bottom: 1rem;">Student Details</h4>
            
            <div class="form-group">
                <label for="academic_year_id">Academic Year</label>
                <select id="academic_year_id" name="academic_year_id" class="form-control" onchange="updateSections()" {{ $user->role === 'student' ? 'required' : '' }}>
                    <option value="">Select Year</option>
                    @foreach($years as $year)
                        <option value="{{ $year->id }}" {{ old('academic_year_id', $user->academic_year_id) == $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="roll_number">Roll Number</label>
                <input type="text" id="roll_number" name="roll_number" class="form-control" value="{{ old('roll_number', $user->roll_number) }}" {{ $user->role === 'student' ? 'required' : '' }}>
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="section_id">Section</label>
                <select id="section_id" name="section_id" class="form-control" {{ $user->role === 'student' ? 'required' : '' }}>
                    <option value="">Select Section</option>
                </select>
            </div>
        </div>

        <!-- Teacher Fields -->
        <div id="teacher_fields" style="display: {{ $user->role === 'teacher' ? 'block' : 'none' }}; padding: 1rem; background: var(--bg-color); border-radius: 0.375rem; margin-bottom: 1.25rem;">
            <h4 style="margin-bottom: 1rem;">Teacher Details</h4>
            <div class="form-group" style="margin-bottom: 0;">
                <label for="teacher_id_number">Teacher ID</label>
                <input type="text" id="teacher_id_number" name="teacher_id_number" class="form-control" value="{{ old('teacher_id_number', $user->teacher_id_number) }}" {{ $user->role === 'teacher' ? 'required' : '' }}>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">Update User</button>
        <a href="{{ $user->role === 'student' ? route('admin.students.index') : route('admin.teachers.index') }}" class="btn" style="background: var(--bg-color); color: var(--text-color); margin-left: 0.5rem;">Cancel</a>
    </form>
</div>

<script>
// Pass PHP data to JS
const academicYears = @json($years);
const currentSectionId = "{{ old('section_id', $user->section_id) }}";

function updateSections() {
    const yearId = document.getElementById('academic_year_id').value;
    const sectionSelect = document.getElementById('section_id');
    
    // Clear current options
    sectionSelect.innerHTML = '<option value="">Select Section</option>';
    
    if (!yearId) return;
    
    // Find the selected year in our JSON data
    const selectedYear = academicYears.find(y => y.id == yearId);
    
    if (selectedYear && selectedYear.sections) {
        selectedYear.sections.forEach(section => {
            const option = document.createElement('option');
            option.value = section.id;
            option.textContent = section.name;
            if (currentSectionId == section.id) {
                option.selected = true;
            }
            sectionSelect.appendChild(option);
        });
    }
}

// Run on page load to initialize section dropdown if it's a student
window.onload = function() {
    if (document.getElementById('role').value === 'student') {
        updateSections();
    }
};
</script>
@endsection
