@extends('layouts.app')

@section('title', 'Edit Student')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center page-header">
    <div>
        <h1 class="mb-1">Edit Student</h1>
        <p class="text-muted mb-0">Update student details</p>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary" id="btn-back-index">← Back to Students</a>
</div>

<div class="card" id="edit-student-card">
    <div class="card-body p-4">
        <form action="{{ route('students.update', $student->id) }}" method="POST" id="edit-student-form">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="firstname" class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                    <input type="text" name="firstname" id="firstname"
                        class="form-control @error('firstname') is-invalid @enderror"
                        value="{{ old('firstname', $student->firstname) }}" required>
                    @error('firstname')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="lastname" class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                    <input type="text" name="lastname" id="lastname"
                        class="form-control @error('lastname') is-invalid @enderror"
                        value="{{ old('lastname', $student->lastname) }}" required>
                    @error('lastname')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="course" class="form-label fw-semibold">Course <span class="text-danger">*</span></label>
                <select name="course" id="course" class="form-select @error('course') is-invalid @enderror" required>
                    <option value="" disabled {{ old('course', $student->course) ? '' : 'selected' }}>Select a course</option>
                    <option value="BSCS" {{ old('course', $student->course) === 'BSCS' ? 'selected' : '' }}>BSCS</option>
                    <option value="BSIS" {{ old('course', $student->course) === 'BSIS' ? 'selected' : '' }}>BSIS</option>
                    <option value="BSIT" {{ old('course', $student->course) === 'BSIT' ? 'selected' : '' }}>BSIT</option>
                </select>
                @error('course')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4" id="btn-update-student">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                        <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                    </svg>
                    Update Student
                </button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary px-4" id="btn-cancel-edit">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
