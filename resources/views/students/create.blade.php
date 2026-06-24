@extends('layouts.app')

@section('title', 'Add Student')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center page-header">
    <div>
        <h1 class="mb-1">Add Student</h1>
        <p class="text-muted mb-0">Register a new student</p>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary" id="btn-back-index">← Back to Students</a>
</div>

<div class="card" id="create-student-card">
    <div class="card-body p-4">
        <form action="{{ route('students.store') }}" method="POST" id="create-student-form">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="firstname" class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                    <input type="text" name="firstname" id="firstname"
                        class="form-control @error('firstname') is-invalid @enderror"
                        value="{{ old('firstname') }}" required placeholder="e.g. John">
                    @error('firstname')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="lastname" class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                    <input type="text" name="lastname" id="lastname"
                        class="form-control @error('lastname') is-invalid @enderror"
                        value="{{ old('lastname') }}" required placeholder="e.g. Doe">
                    @error('lastname')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="course" class="form-label fw-semibold">Course <span class="text-danger">*</span></label>
                <select name="course" id="course" class="form-select @error('course') is-invalid @enderror" required>
                    <option value="" disabled {{ old('course') ? '' : 'selected' }}>Select a course</option>
                    <option value="BSCS" {{ old('course') === 'BSCS' ? 'selected' : '' }}>BSCS</option>
                    <option value="BSIS" {{ old('course') === 'BSIS' ? 'selected' : '' }}>BSIS</option>
                    <option value="BSIT" {{ old('course') === 'BSIT' ? 'selected' : '' }}>BSIT</option>
                </select>
                @error('course')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4" id="btn-save-student">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
                    </svg>
                    Save Student
                </button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary px-4" id="btn-cancel-create">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection