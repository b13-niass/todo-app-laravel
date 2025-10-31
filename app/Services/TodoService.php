<?php

namespace App\Services;

use App\Contracts\Repositories\TodoRepositoryInterface;
use App\Contracts\Services\TodoServiceInterface;
use App\Models\Todo;
use Illuminate\Database\Eloquent\Collection;


class TodoService implements TodoServiceInterface
{
    public function __construct(
        protected TodoRepositoryInterface $todoRepository
    ) {}

    public function getTodosGroupedByType(): Collection
    {
        return $this->todoRepository->getAllGroupedByType();
    }

    public function getTodoById(int $id): ?Todo
    {
        return $this->todoRepository->findById($id);
    }

    public function createTodo(array $data, int $userId): Todo
    {
        $data['user_id'] = $userId;

        $data['completed'] = $data['completed'] ?? false;

        return $this->todoRepository->create($data);
    }

    public function updateTodo(Todo $todo, array $data, int $userId): bool
    {
        if (!$this->canUserModifyTodo($todo, $userId)) {
            throw new AuthorizationException('You are not authorized to update this todo.');
        }

        $data['completed'] = $data['completed'] ?? false;

        return $this->todoRepository->update($todo, $data);
    }

    public function deleteTodo(Todo $todo, int $userId): bool
    {
        if (!$this->canUserModifyTodo($todo, $userId)) {
            throw new AuthorizationException('You are not authorized to delete this todo.');
        }

        return $this->todoRepository->delete($todo);
    }

    public function canUserModifyTodo(Todo $todo, int $userId): bool
    {
        return $this->todoRepository->isOwner($todo, $userId);
    }
}
