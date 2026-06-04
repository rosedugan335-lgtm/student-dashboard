@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Create New Task</h1>
    <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('todos.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title') }}" placeholder="Enter task title" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="priority" class="form-label fw-semibold">Priority <span class="text-danger">*</span></label>
                <select name="priority" id="priority" class="form-select @error('priority') is-invalid @enderror" required>
                    <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high"   {{ old('priority') === 'high'   ? 'selected' : '' }}>High</option>
                </select>
                @error('priority')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="due_date" class="form-label fw-semibold">Due Date</label>
                <input type="date" name="due_date" id="due_date"
                    class="form-control @error('due_date') is-invalid @enderror"
                    value="{{ old('due_date') }}">
                @error('due_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_completed" id="is_completed" value="1"
                        {{ old('is_completed') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_completed">Mark as Completed</label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Save Task</button>
                <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
