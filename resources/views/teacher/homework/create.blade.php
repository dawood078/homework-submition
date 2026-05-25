@extends('layouts.app')

@section('title', 'Create Homework')

@section('content')
<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('teacher.homework.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label for="title">Homework Title</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>
        
        <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" class="form-control" value="{{ old('subject') }}" required>
        </div>
        
        <div class="form-group">
            <label for="description">Description & Instructions</label>
            <textarea id="description" name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
        </div>
        
        <div class="form-group">
            <label for="attachment">Attachment (PDF only, optional)</label>
            <input type="file" id="attachment" name="attachment" class="form-control" accept=".pdf">
        </div>
        
        <div class="form-group">
            <label for="deadline">Deadline</label>
            <input type="datetime-local" id="deadline" name="deadline" class="form-control" value="{{ old('deadline') }}" required>
        </div>
        
        <div class="form-group">
            <label for="total_marks">Total Marks</label>
            <input type="number" id="total_marks" name="total_marks" class="form-control" min="1" value="{{ old('total_marks', 100) }}" required>
        </div>
        
        <div class="form-group" style="display: flex; gap: 1rem;">
            <div style="flex: 1;">
                <label for="academic_year_id">Target Year</label>
                <select id="academic_year_id" name="academic_year_id" class="form-control" onchange="updateSections()" required>
                    <option value="">Select Year</option>
                    @foreach($years as $year)
                        <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex: 1;">
                <label for="section_id">Target Section</label>
                <select id="section_id" name="section_id" class="form-control" required>
                    <option value="">Select Section</option>
                </select>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">Create Homework</button>
        <a href="{{ route('teacher.dashboard') }}" class="btn" style="background: var(--bg-color); color: var(--text-color); margin-left: 0.5rem;">Cancel</a>
    </form>
</div>

<script>
// Pass PHP data to JS
const academicYears = @json($years);
const oldSectionId = "{{ old('section_id') }}";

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
window.onload = updateSections;
</script>
@endsection
