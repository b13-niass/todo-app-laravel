<?php

namespace App\Http\Controllers;

use App\Contracts\Services\TodoServiceInterface;
use App\Http\Requests\Todo\StoreTodoRequest;
use App\Http\Requests\Todo\UpdateTodoRequest;
use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TodoController extends Controller
{
    public function __construct(
        protected TodoServiceInterface $todoService
    ) {}

    public function index(): View
    {
        $todos = $this->todoService->getTodosGroupedByType();

        return view('todos.index', compact('todos'));
    }

    public function create(): View
    {
        return view('todos.create');
    }

    public function store(StoreTodoRequest $request): RedirectResponse
    {
        $this->todoService->createTodo(
            $request->validated(),
            auth()->id()
        );

        return redirect()->route('todo.index')
            ->with('success', 'Todo created successfully!');
    }


    public function show(Todo $todo): View
    {
        return view('todos.show', compact('todo'));
    }

    public function edit(Todo $todo): View|RedirectResponse
    {
        if (!$this->todoService->canUserModifyTodo($todo, auth()->id())) {
            abort(403, 'You are not authorized to edit this todo.');
        }

        return view('todos.edit', compact('todo'));
    }

    public function update(UpdateTodoRequest $request, Todo $todo): RedirectResponse
    {
        $this->todoService->updateTodo(
            $todo,
            $request->validated(),
            auth()->id()
        );

        return redirect()->route('todo.index')
            ->with('success', 'Todo updated successfully!');
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        try {
            $this->todoService->deleteTodo($todo, auth()->id());

            return redirect()->route('todo.index')
                ->with('success', 'Todo deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

}
