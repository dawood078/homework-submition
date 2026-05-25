@extends('layouts.app')

@section('title', 'Create New User')

@section('content')
<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email Address (Gmail etc.)</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" class="form-control" onchange="toggleFields()" required>
                <option value="">Select Role</option>
                <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
            </select>
        </div>

        <!-- Student Fields -->
        <div id="student_fields" style="display: none; padding: 1rem; background: var(--bg-color); border-radius: 0.375rem; margin-bottom: 1.25rem;">
            <h4 style="margin-bottom: 1rem;">Student Details</h4>
            
            <div class="form-group">
                <label for="academic_year_id">Academic Year</label>
                <select id="academic_year_id" name="academic_year_id" class="form-control" onchange="updateSections()">
                    <option value="">Select Year</option>
                    @foreach($years as $year)
                        <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="roll_number">Roll Number</label>
                <input type="text" id="roll_number" name="roll_number" class="form-control" value="{{ old('roll_number') }}">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label for="section_id">Section</label>
                <select id="section_id" name="section_id" class="form-control">
                    <option value="">Select Section</option>
                </select>
            </div>
        </div>

        <!-- Teacher Fields -->
        <div id="teacher_fields" style="display: none; padding: 1rem; background: var(--bg-color); border-radius: 0.375rem; margin-bottom: 1.25rem;">
            <h4 style="margin-bottom: 1rem;">Teacher Details</h4>
            <div class="form-group" style="margin-bottom: 0;">
                <label for="teacher_id_number">Teacher ID</label>
                <input type="text" id="teacher_id_number" name="teacher_id_number" class="form-control" value="{{ old('teacher_id_number') }}">
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">Create User</button>
        <a href="{{ route('admin.students.index') }}" class="btn" style="background: var(--bg-color); color: var(--text-color); margin-left: 0.5rem;">Cancel</a>
    </form>
</div>

<script>
// Pass PHP data to JS
const academicYears = @json($years);
const oldSectionId = "{{ old('section_id') }}";

function toggleFields() {
    const role = document.getElementById('role').value;
    const studentFields = document.getElementById('student_fields');
    const teacherFields = document.getElementById('teacher_fields');

    if (role === 'student') {
        studentFields.style.display = 'block';
        teacherFields.style.display = 'none';
        document.getElementById('academic_year_id').required = true;
        document.getElementById('roll_number').required = true;
        document.getElementById('section_id').required = true;
        document.getElementById('teacher_id_number').required = false;
        
        // Populate sections if year is already selected (e.g. on validation error)
        updateSections();
    } else if (role === 'teacher') {
        studentFields.style.display = 'none';
        teacherFields.style.display = 'block';
        document.getElementById('academic_year_id').required = false;
        document.getElementById('roll_number').required = false;
        document.getElementById('section_id').required = false;
        document.getElementById('teacher_id_number').required = true;
    } else {
        studentFields.style.display = 'none';
        teacherFields.style.display = 'none';
        document.getElementById('academic_year_id').required = false;
        document.getElementById('roll_number').required = false;
        document.getElementById('section_id').required = false;
        document.getElementById('teacher_id_number').required = false;
    }
}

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
            if (oldSectionId == section.id) {
                option.selected = true;
            }
            sectionSelect.appendChild(option);
        });
    }
}

// Run on page load to handle validation errors
window.onload = toggleFields;
</script>
@endsection
