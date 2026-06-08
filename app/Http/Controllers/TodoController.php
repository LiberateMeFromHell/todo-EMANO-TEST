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
        $query = Todo::query();

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->filled('status') && in_array($request->status, ['Pending', 'Completed'])) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority') && in_array($request->priority, ['Normal', 'Medium', 'High'])) {
            $query->where('priority', $request->priority);
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'created_date');
        $sortOrder = $request->input('sort_order', 'desc');

        $allowedSorts = ['title', 'priority', 'status', 'due_date', 'created_date'];
        if (in_array($sortBy, $allowedSorts) && in_array($sortOrder, ['asc', 'desc'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_date', 'desc');
        }

        $todos = $query->paginate(10)->withQueryString();

        // Calculate statistics
        $stats = [
            'total' => Todo::count(),
            'completed' => Todo::where('status', 'Completed')->count(),
            'pending' => Todo::where('status', 'Pending')->count(),
            'high_priority' => Todo::where('priority', 'High')->count(),
        ];

        return view('todos.index', compact('todos', 'stats'));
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
            'priority' => 'required|string|in:Normal,Medium,High',
            'due_date' => 'nullable|date',
        ]);

        $todo = Todo::create($validated);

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
            'title' => 'sometimes|required|string|max:255',
            'priority' => 'sometimes|required|string|in:Normal,Medium,High',
            'status' => 'sometimes|required|string|in:Pending,Completed',
            'due_date' => 'nullable|date',
        ]);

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
