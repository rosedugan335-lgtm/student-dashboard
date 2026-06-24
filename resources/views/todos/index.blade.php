@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="d-flex justify-content-between align-items-center page-header">
    <div>
        <h1 class="mb-1">My Tasks</h1>
        <p class="text-muted mb-0">Manage and track your todos</p>
    </div>
    <a href="{{ route('todos.create') }}" class="btn btn-primary" id="btn-new-task">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 16 16">
            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
        </svg>
        New Task
    </a>
</div>

{{-- Filter Section --}}
<div class="card mb-4" id="filter-card">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('todos.index') }}" id="filter-form">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="filter-priority" class="form-label fw-semibold text-muted small mb-1">Priority</label>
                    <select name="priority" id="filter-priority" class="form-select">
                        <option value="">All Priorities</option>
                        <option value="normal" {{ $priority === 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="medium" {{ $priority === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ $priority === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filter-status" class="form-label fw-semibold text-muted small mb-1">Status</label>
                    <select name="status" id="filter-status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary" id="btn-apply-filter">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                            <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.128.334L10 8.692V13.5a.5.5 0 0 1-.342.474l-3 1A.5.5 0 0 1 6 14.5V8.692L1.628 3.834A.5.5 0 0 1 1.5 3.5z"/>
                        </svg>
                        Filter
                    </button>
                    @if($priority || $status)
                        <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary" id="btn-clear-filter">Clear</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Active Filters Indicator --}}
@if($priority || $status)
<div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
    <span class="text-muted small fw-semibold">Active filters:</span>
    @if($priority)
        <span class="badge badge-priority-{{ $priority }}">
            Priority: {{ ucfirst($priority) }}
        </span>
    @endif
    @if($status)
        <span class="badge badge-status-{{ $status }}">
            Status: {{ ucfirst($status) }}
        </span>
    @endif
    <span class="text-muted small">&mdash; {{ $todos->count() }} {{ Str::plural('result', $todos->count()) }}</span>
</div>
@endif

{{-- Task List --}}
<div class="card" id="tasks-card">
    <div class="card-body p-0">
        @if($todos->isEmpty())
            <div class="text-center py-5 px-3">
                <div class="mb-3" style="font-size: 3rem;">📋</div>
                <h5 class="fw-bold text-muted mb-2">No tasks found</h5>
                <p class="text-muted mb-3">
                    @if($priority || $status)
                        No tasks match your current filters. Try adjusting them.
                    @else
                        You don't have any tasks yet. Create one to get started!
                    @endif
                </p>
                @if($priority || $status)
                    <a href="{{ route('todos.index') }}" class="btn btn-outline-primary" id="btn-clear-empty">Clear Filters</a>
                @else
                    <a href="{{ route('todos.create') }}" class="btn btn-primary" id="btn-create-first">Create your first task</a>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tasks-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Title</th>
                            <th style="width: 120px;">Priority</th>
                            <th style="width: 120px;">Status</th>
                            <th style="width: 130px;">Due Date</th>
                            <th style="width: 200px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($todos as $todo)
                            <tr class="{{ $todo->is_completed ? 'opacity-60' : '' }}">
                                <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                                <td>
                                    <a href="{{ route('todos.show', $todo->id) }}" class="text-decoration-none text-dark fw-semibold todo-title">
                                        @if($todo->is_completed)
                                            <s class="text-muted">{{ $todo->title }}</s>
                                        @else
                                            {{ $todo->title }}
                                        @endif
                                    </a>
                                </td>
                                <td>
                                    <span class="badge badge-priority-{{ $todo->priority }}">
                                        {{ ucfirst($todo->priority) }}
                                    </span>
                                </td>
                                <td>
                                    @if($todo->is_completed)
                                        <span class="badge badge-status-completed">Completed</span>
                                    @else
                                        <span class="badge badge-status-pending">Pending</span>
                                    @endif
                                </td>
                                <td class="text-muted small">
                                    {{ $todo->due_date ? $todo->due_date->format('M d, Y') : '—' }}
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('todos.show', $todo->id) }}" class="btn btn-sm btn-outline-secondary" title="View">View</a>
                                        <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">Edit</a>
                                        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this task?');">Delete</button>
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

@section('styles')
<style>
    .todo-title {
        transition: color 0.2s ease;
    }
    .todo-title:hover {
        color: #667eea !important;
    }
    .opacity-60 {
        opacity: 0.6;
    }
</style>
@endsection
