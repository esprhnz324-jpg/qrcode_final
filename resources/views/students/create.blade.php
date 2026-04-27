@extends('layouts.app')

@section('content')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
@endsection


<div class="page-header">
    <div>
        <div class="page-title">Add New Student</div>
        <div class="page-subtitle">Fill in the student's information below</div>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-ghost">← Back to List</a>
</div>

@if($errors->any())
    <div class="error-banner">
        <strong>Please fix the following errors:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-card">
    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Student Information --}}
        <div class="form-section">
            <div class="section-label">Student Information</div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Student ID <span class="required">*</span></label>
                    <input type="text" name="student_id"
                           class="form-control @error('student_id') is-error @enderror"
                           placeholder="e.g. 2024-00001"
                           value="{{ old('student_id') }}" required>
                    @error('student_id') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-error @enderror"
                           placeholder="e.g. Juan Dela Cruz"
                           value="{{ old('name') }}" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Course <span class="required">*</span></label>
                    <input type="text" name="course"
                           class="form-control @error('course') is-error @enderror"
                           placeholder="e.g. BSIT"
                           value="{{ old('course') }}" required>
                </div>

                <div class="form-group">
                    <label>Year Level <span class="required">*</span></label>
                    <select name="year_level" class="form-control" required>
                        <option value="">— Select Year —</option>
                        @foreach(['1st Year','2nd Year','3rd Year','4th Year'] as $year)
                            <option value="{{ $year }}" {{ old('year_level') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Gender <span class="required">*</span></label>
                    <select name="gender" class="form-control" required>
                        <option value="">— Select Gender —</option>
                        <option value="male"   {{ old('gender') == 'male'   ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other"  {{ old('gender') == 'other'  ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Birthday <span class="required">*</span></label>
                    <input type="date" name="birthday"
                           class="form-control"
                           value="{{ old('birthday') }}" required>
                </div>
            </div>
        </div>

        {{-- Contact Information --}}
        <div class="form-section">
            <div class="section-label">Contact Information</div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-error @enderror"
                           placeholder="e.g. juan@email.com"
                           value="{{ old('email') }}" required>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Phone Number <span class="required">*</span></label>
                    <input type="text" name="phone"
                           class="form-control"
                           placeholder="e.g. 09XXXXXXXXX"
                           value="{{ old('phone') }}" required>
                </div>

                <div class="form-group full">
                    <label>Address <span class="required">*</span></label>
                    <input type="text" name="address"
                           class="form-control"
                           placeholder="e.g. Quezon City, Metro Manila"
                           value="{{ old('address') }}" required>
                </div>
            </div>
        </div>

        {{-- Profile Picture --}}
        <div class="form-section">
            <div class="section-label">Profile Picture</div>
            <div class="upload-area">
                <input type="file" name="picture" accept="image/*" id="pictureInput">
                <div class="upload-icon">📷</div>
                <div class="upload-text"><strong>Click to browse</strong> or drag & drop</div>
                <div class="upload-hint">JPG, JPEG, PNG · Max 2MB</div>
            </div>
            <div class="preview-wrap" id="preview-wrap">
                <img id="preview-img" src="" alt="Preview" class="preview-img">
                <div style="font-size:12px; color:var(--text-3); margin-top:8px;">Preview</div>
            </div>
        </div>

        
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Save Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('pictureInput').addEventListener('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-img').src = e.target.result;
                document.getElementById('preview-wrap').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection