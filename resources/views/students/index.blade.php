@extends('layouts.app')

@section('content')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection


<div class="page-header">
    <div>
        <div class="page-title">Students</div>
        <div class="page-meta">{{ $students->count() }} {{ Str::plural('record', $students->count()) }} found</div>
    </div>
    <div class="toolbar">
        <form method="GET" action="{{ route('students.index') }}" style="display:flex; gap:8px; flex-wrap:wrap;">
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" name="search" class="search-input"
                       placeholder="Search name, ID, course…"
                       value="{{ $search ?? '' }}">
            </div>
            <button type="submit" class="btn btn-ghost">Search</button>
            @if($search)
                <a href="{{ route('students.index') }}" class="btn btn-ghost">Clear</a>
            @endif
        </form>
        <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
    </div>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Year</th>
                <th>Email</th>
                <th>Phone</th>
                <th>QR</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
            <tr>
                <td>
                    <div style="display:flex; align-items:center; gap:12px;">
                        @if($student->picture)
                            <img src="{{ asset('storage/' . $student->picture) }}"
                                 alt="{{ $student->name }}" class="student-avatar">
                        @else
                            <div class="no-avatar">👤</div>
                        @endif
                        <div>
                            <div class="student-name">{{ $student->name }}</div>
                            <div class="student-id">{{ $student->student_id }}</div>
                        </div>
                    </div>
                </td>
                <td><span class="badge badge-green">{{ $student->course }}</span></td>
                <td style="color: var(--text-2); font-size:13px;">{{ $student->year_level }}</td>
                <td style="color: var(--text-2); font-size:13px;">{{ $student->email }}</td>
                <td style="color: var(--text-2); font-size:13px;">{{ $student->phone }}</td>
                <td>
                    <div class="qr-mini">
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(48)->color(42,92,69)->generate($student->student_id . ' - ' . $student->name) !!}
                    </div>
                </td>
                <td>
                    <div class="actions">
                        <a href="{{ route('students.show', $student) }}" class="btn-sm btn-view">View</a>
                        <a href="{{ route('students.edit', $student) }}" class="btn-sm btn-edit">Edit</a>
                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm btn-delete"
                                    onclick="return confirm('Delete {{ $student->name }}? This cannot be undone.')">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <div class="empty-icon">📋</div>
                        <div class="empty-title">No students found</div>
                        <div class="empty-desc">
                            @if($search)
                                No results for "{{ $search }}". <a href="{{ route('students.index') }}">Clear search</a>
                            @else
                                Get started by <a href="{{ route('students.create') }}">adding your first student →</a>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection