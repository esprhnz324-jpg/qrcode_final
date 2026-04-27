@extends('layouts.app')

@section('content')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

<div class="page-header">
    <div>
        <div class="page-title">Edit Student</div>
        <div class="page-subtitle">Updating record for {{ $student->name }}</div>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-ghost">← Back to List</a>
</div>

<div class="form-card">
    <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        {{-- Student Information --}}
        <div class="form-section">
            <div class="section-label">Student Information</div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Student ID <span class="required">*</span></label>
                    <input type="text" name="student_id" class="form-control"
                           value="{{ $student->student_id }}" required>
                </div>

                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control"
                           value="{{ $student->name }}" required>
                </div>

                <div class="form-group">
                    <label>Course <span class="required">*</span></label>
                    <input type="text" name="course" class="form-control"
                           value="{{ $student->course }}" required>
                </div>

                <div class="form-group">
                    <label>Year Level <span class="required">*</span></label>
                    <select name="year_level" class="form-control" required>
                        @foreach(['1st Year','2nd Year','3rd Year','4th Year'] as $year)
                            <option value="{{ $year }}" {{ $student->year_level == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Gender <span class="required">*</span></label>
                    <select name="gender" class="form-control" required>
                        @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $val => $label)
                            <option value="{{ $val }}" {{ $student->gender == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Birthday <span class="required">*</span></label>
                    <input type="date" name="birthday" class="form-control"
                           value="{{ $student->birthday }}" required>
                </div>
            </div>
        </div>

        {{-- Contact Information --}}
        <div class="form-section">
            <div class="section-label">Contact Information</div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control"
                           value="{{ $student->email }}" required>
                </div>

                <div class="form-group">
                    <label>Phone Number <span class="required">*</span></label>
                    <input type="text" name="phone" class="form-control"
                           value="{{ $student->phone }}" required>
                </div>

                <div class="form-group full">
                    <label>Address <span class="required">*</span></label>
                    <input type="text" name="address" class="form-control"
                           value="{{ $student->address }}" required>
                </div>
            </div>
        </div>

        {{-- Profile Picture --}}
        <div class="form-section">
            <div class="section-label">Profile Picture</div>

            <div class="current-pic-row">
                @if($student->picture)
                    <img src="{{ asset('storage/' . $student->picture) }}"
                         id="preview-img"
                         class="current-pic" alt="Current photo">
                @else
                    <div class="no-pic-placeholder">👤</div>
                    <img id="preview-img" src="" alt="" class="current-pic" style="display:none;">
                @endif
                <div>
                    <div style="font-size:13px; font-weight:600; color:var(--text);">
                        {{ $student->picture ? 'Current profile photo' : 'No photo uploaded' }}
                    </div>
                    <div style="font-size:12px; color:var(--text-3); margin-top:3px;">
                        Upload a new image below to replace it
                    </div>
                </div>
            </div>

            <div class="upload-area">
                <input type="file" name="picture" accept="image/*" id="pictureInput">
                <div class="upload-text"><strong>Click to browse</strong> or drag & drop a new photo</div>
                <div class="upload-hint">JPG, JPEG, PNG · Max 2MB</div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Update Student</button>
            <a href="{{ route('students.show', $student) }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('pictureInput').addEventListener('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = document.getElementById('preview-img');
                img.src = e.target.result;
                img.style.display = 'block';
                img.style.border = '2px solid var(--accent)';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection