<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $priority = $request->query('priority');
        $status = $request->query('status');

        // Validate filter values against allow-lists
        $validPriorities = ['normal', 'medium', 'high'];
        $validStatuses = ['pending', 'completed'];

        if ($priority !== null && !in_array($priority, $validPriorities, true)) {
            $priority = null;
        }
        if ($status !== null && !in_array($status, $validStatuses, true)) {
            $status = null;
        }

        $todos = Todo::query()
            ->when($priority, function ($query, $priority) {
                $query->where('priority', $priority);
            })
            ->when($status !== null, function ($query) use ($status) {
                $query->where('is_completed', $status === 'completed');
            })
            ->orderBy('created_date', 'desc')
            ->get();

        return view('todos.index', compact('todos', 'priority', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|in:normal,medium,high',
            'is_completed' => 'sometimes|boolean',
            'due_date' => 'nullable|date_format:Y-m-d',
        ]);

        $validated['is_completed'] = $request->has('is_completed');

        Todo::create($validated);

        return redirect()->route('todos.index')->with('success', 'Todo created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        return view('todos.show', compact('todo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|in:normal,medium,high',
            'is_completed' => 'sometimes|boolean',
            'due_date' => 'nullable|date_format:Y-m-d',
        ]);

        $validated['is_completed'] = $request->has('is_completed');

        $todo->update($validated);

        return redirect()->route('todos.index')->with('success', 'Todo updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'Todo deleted successfully.');
    }
}
