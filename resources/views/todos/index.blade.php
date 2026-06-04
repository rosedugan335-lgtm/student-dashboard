@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">My Tasks</h1>
    <a href="{{ route('todos.create') }}" class="btn btn-primary">+ New Task</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        @if($todos->isEmpty())
            <div class="text-center text-muted py-5">
                <p class="fs-5">No tasks yet.</p>
                <a href="{{ route('todos.create') }}" class="btn btn-outline-primary">Create your first task</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($todos as $todo)
                            <tr class="{{ $todo->is_completed ? 'text-muted' : '' }}">
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($todo->is_completed)
                                        <s>{{ $todo->title }}</s>
                                    @else
                                        {{ $todo->title }}
                                    @endif
                                </td>
                                <td>
                                    <span class="priority-{{ $todo->priority }}">
                                        {{ ucfirst($todo->priority) }}
                                    </span>
                                </td>
                                <td>
                                    @if($todo->is_completed)
                                        <span class="badge bg-success">Completed</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $todo->due_date ? $todo->due_date->format('M d, Y') : '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('todos.show', $todo->id) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this task?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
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
