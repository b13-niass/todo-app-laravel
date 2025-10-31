<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::with('user')
            ->latest()
            ->get()
            ->groupBy('type');

        return response()->json([
            'success' => true,
            'data' => [
                'work' => $todos->get('work', collect()),
                'personal' => $todos->get('personal', collect()),
                'other' => $todos->get('other', collect()),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:personal,work,other',
            'due_date' => 'required|date',
            'completed' => 'boolean',
        ]);

        $todo = $request->user()->todos()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Todo created successfully!',
            'data' => $todo->load('user')
        ], 201);
    }

    public function show(Todo $todo)
    {
        return response()->json([
            'success' => true,
            'data' => $todo->load('user')
        ]);
    }

    public function update(Request $request, Todo $todo)
    {
        if ($request->user()->id !== $todo->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:personal,work,other',
            'due_date' => 'required|date',
            'completed' => 'boolean',
        ]);

        $todo->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Todo updated successfully!',
            'data' => $todo->load('user')
        ]);
    }

    public function destroy(Request $request, Todo $todo)
    {
        if ($request->user()->id !== $todo->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $todo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Todo deleted successfully!'
        ]);
    }
}
