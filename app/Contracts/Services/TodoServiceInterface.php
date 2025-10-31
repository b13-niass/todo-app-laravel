<?php
namespace App\Contracts\Services;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Collection;

interface TodoServiceInterface
{
    public function getTodosGroupedByType(): Collection;
    public function getTodoById(int $id): ?Todo;
    public function createTodo(array $data, int $userId): Todo;
    public function updateTodo(Todo $todo, array $data, int $userId): bool;
    public function deleteTodo(Todo $todo, int $userId): bool;
    public function canUserModifyTodo(Todo $todo, int $userId): bool;
}
