@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Task Details</h1>
    <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3 text-muted">Title</dt>
            <dd class="col-sm-9 fw-semibold">{{ $todo->title }}</dd>

            <dt class="col-sm-3 text-muted">Priority</dt>
            <dd class="col-sm-9">
                <span class="priority-{{ $todo->priority }}">{{ ucfirst($todo->priority) }}</span>
            </dd>

            <dt class="col-sm-3 text-muted">Status</dt>
            <dd class="col-sm-9">
                @if($todo->is_completed)
                    <span class="badge bg-success">Completed</span>
                @else
                    <span class="badge bg-secondary">Pending</span>
                @endif
            </dd>

            <dt class="col-sm-3 text-muted">Due Date</dt>
            <dd class="col-sm-9">{{ $todo->due_date ? $todo->due_date->format('F d, Y') : '—' }}</dd>

            <dt class="col-sm-3 text-muted">Created</dt>
            <dd class="col-sm-9 text-muted">{{ $todo->created_date ? $todo->created_date->format('M d, Y H:i') : '—' }}</dd>

            <dt class="col-sm-3 text-muted">Last Modified</dt>
            <dd class="col-sm-9 text-muted">{{ $todo->modified_date ? $todo->modified_date->format('M d, Y H:i') : '—' }}</dd>
        </dl>
    </div>
    <div class="card-footer d-flex gap-2 bg-white border-top">
        <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-primary">Edit Task</a>
        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Delete this task?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Delete Task</button>
        </form>
    </div>
</div>
@endsection
