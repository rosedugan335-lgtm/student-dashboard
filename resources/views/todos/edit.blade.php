@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="d-flex justify-content-between align-items-center page-header">
    <div>
        <h1 class="mb-1">Edit Task</h1>
        <p class="text-muted mb-0">Update your task details</p>
    </div>
    <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary" id="btn-back-index">← Back to Tasks</a>
</div>

<div class="card" id="edit-task-card">
    <div class="card-body p-4">
        <form action="{{ route('todos.update', $todo->id) }}" method="POST" id="edit-task-form">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $todo->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="priority" class="form-label fw-semibold">Priority <span class="text-danger">*</span></label>
                    <select name="priority" id="priority" class="form-select @error('priority') is-invalid @enderror" required>
                        <option value="normal" {{ old('priority', $todo->priority) === 'normal' ? 'selected' : '' }}>🔵 Normal</option>
                        <option value="medium" {{ old('priority', $todo->priority) === 'medium' ? 'selected' : '' }}>🟠 Medium</option>
                        <option value="high"   {{ old('priority', $todo->priority) === 'high'   ? 'selected' : '' }}>🔴 High</option>
                    </select>
                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="due_date" class="form-label fw-semibold">Due Date</label>
                    <input type="date" name="due_date" id="due_date"
                        class="form-control @error('due_date') is-invalid @enderror"
                        value="{{ old('due_date', $todo->due_date?->format('Y-m-d')) }}">
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_completed" id="is_completed" value="1"
                        {{ old('is_completed', $todo->is_completed) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_completed">Mark as Completed</label>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4" id="btn-update-task">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                        <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                    </svg>
                    Update Task
                </button>
                <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary px-4" id="btn-cancel-edit">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
