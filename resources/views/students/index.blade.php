@extends('layouts.app')

@section('title', 'Students')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center page-header">
    <div>
        <h1 class="mb-1">Students</h1>
        <p class="text-muted mb-0">Manage and track student records</p>
    </div>
    <a href="{{ route('students.create') }}" class="btn btn-primary" id="btn-new-student">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 16 16">
            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
        </svg>
        Add Student
    </a>
</div>

<div class="card" id="students-card">
    <div class="card-body p-0">
        @if($students->isEmpty())
            <div class="text-center py-5 px-3">
                <div class="mb-3" style="font-size: 3rem;">🎓</div>
                <h5 class="fw-bold text-muted mb-2">No students found</h5>
                <p class="text-muted mb-3">There are no student records yet. Add a student to get started!</p>
                <a href="{{ route('students.create') }}" class="btn btn-primary" id="btn-create-first-student">Add your first student</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="students-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Name</th>
                            <th>Course</th>
                            <th style="width: 200px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td class="text-muted fw-semibold">{{ $student->id }}</td>
                                <td class="fw-semibold">{{ $student->lastname }}, {{ $student->firstname }}</td>
                                <td>
                                    <span class="badge bg-secondary px-2.5 py-1.5" style="border-radius: 50px; font-size: 0.78rem;">
                                        {{ $student->course }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this student?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection