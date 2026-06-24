@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div class="d-flex justify-content-between align-items-center page-header">
    <div>
        <h1 class="mb-1">Task Details</h1>
        <p class="text-muted mb-0">View complete task information</p>
    </div>
    <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary" id="btn-back-index">← Back to Tasks</a>
</div>

<div class="card" id="show-task-card">
    <div class="card-body p-4">
        <div class="mb-4">
            <h2 class="fw-bold mb-3" id="task-title">
                @if($todo->is_completed)
                    <s class="text-muted">{{ $todo->title }}</s>
                @else
                    {{ $todo->title }}
                @endif
            </h2>

            <div class="d-flex gap-2 flex-wrap">
                <span class="badge badge-priority-{{ $todo->priority }}">
                    {{ ucfirst($todo->priority) }} Priority
                </span>
                @if($todo->is_completed)
                    <span class="badge badge-status-completed">Completed</span>
                @else
                    <span class="badge badge-status-pending">Pending</span>
                @endif
            </div>
        </div>

        <hr>

        <dl class="row mb-0 mt-4">
            <dt class="col-sm-3 text-muted fw-semibold">Due Date</dt>
            <dd class="col-sm-9">{{ $todo->due_date ? $todo->due_date->format('F d, Y') : '— Not set' }}</dd>

            <dt class="col-sm-3 text-muted fw-semibold">Created</dt>
            <dd class="col-sm-9 text-muted">{{ $todo->created_date ? $todo->created_date->format('M d, Y \a\t H:i') : '—' }}</dd>

            <dt class="col-sm-3 text-muted fw-semibold">Last Modified</dt>
            <dd class="col-sm-9 text-muted">{{ $todo->modified_date ? $todo->modified_date->format('M d, Y \a\t H:i') : '—' }}</dd>
        </dl>
    </div>

    <div class="card-footer d-flex gap-2 bg-white border-top p-3">
        <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-primary" id="btn-edit-task">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
            </svg>
            Edit Task
        </a>
        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" id="delete-task-form">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger" id="btn-delete-task"
                onclick="return confirm('Are you sure you want to delete this task?');">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                </svg>
                Delete
            </button>
        </form>
    </div>
</div>
@endsection
