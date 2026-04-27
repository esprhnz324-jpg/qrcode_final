@extends('layouts.app')

@section('content')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/show.css') }}">
@endsection

<div class="container-page">

    <div class="page-header">
        <div class="page-title">Student Profile</div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-edit">Edit</a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="show-grid">

        {{-- LEFT --}}
        <div class="card profile-card">
            @if($student->picture)
                <img src="{{ asset('storage/' . $student->picture) }}" class="profile-pic">
            @else
                <div class="no-pic-large">👤</div>
            @endif

            <div class="profile-name">{{ $student->name }}</div>
            <div class="profile-id">{{ $student->student_id }}</div>
            <div class="course-badge">{{ $student->course }} — {{ $student->year_level }}</div>

            <div class="qr-section">
                <div class="qr-label">QR Code</div>
                <div id="qr-section">{!! $qr !!}</div>

                <button onclick="printQR()" class="btn btn-print" style="margin-top:12px; width:100%;">
                    Print QR
                </button>
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="card info-card">

            <div class="info-section-title">Personal Information</div>
            <div class="info-grid">
                <div>
                    <div class="info-label">Student ID</div>
                    <div class="info-value">{{ $student->student_id }}</div>
                </div>
                <div>
                    <div class="info-label">Full Name</div>
                    <div class="info-value">{{ $student->name }}</div>
                </div>
                <div>
                    <div class="info-label">Course</div>
                    <div class="info-value">{{ $student->course }}</div>
                </div>
                <div>
                    <div class="info-label">Year Level</div>
                    <div class="info-value">{{ $student->year_level }}</div>
                </div>
                <div>
                    <div class="info-label">Gender</div>
                    <div class="info-value">{{ $student->gender }}</div>
                </div>
                <div>
                    <div class="info-label">Birthday</div>
                    <div class="info-value">{{ $student->birthday }}</div>
                </div>
            </div>

            <div class="info-section-title">Contact Information</div>
            <div class="info-grid">
                <div>
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $student->email }}</div>
                </div>
                <div>
                    <div class="info-label">Phone</div>
                    <div class="info-value">{{ $student->phone }}</div>
                </div>
                <div style="grid-column:1/-1;">
                    <div class="info-label">Address</div>
                    <div class="info-value">{{ $student->address }}</div>
                </div>
            </div>

            <div class="btn-row" style="display:flex; gap:10px; align-items:center;">
                <a href="{{ route('students.edit', $student) }}" class="btn btn-edit">Edit</a>

                <form action="{{ route('students.destroy', $student) }}" method="POST" style="margin:0;">
                    @csrf @method('DELETE')
                    <button class="btn"
                        style="background:rgba(255,79,106,0.1); border:1px solid rgba(255,79,106,0.3); color:#ff4f6a;">
                        Delete
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
function printQR() {
    var qrContent = document.getElementById('qr-section').innerHTML;
    var w = window.open('', '', 'height=500,width=400');
    w.document.write('<body style="text-align:center;font-family:sans-serif;padding:20px;">');
    w.document.write('<h3>{{ $student->name }}</h3>');
    w.document.write('<p style="font-size:12px;color:#666;">{{ $student->student_id }}</p>');
    w.document.write(qrContent);
    w.document.write('</body>');
    w.document.close();
    w.print();
}
</script>

@endsection