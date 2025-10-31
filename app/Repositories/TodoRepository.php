<?php

namespace App\Repositories;

use App\Contracts\Repositories\TodoRepositoryInterface;
use App\Models\Todo;
use Illuminate\Database\Eloquent\Collection;

class TodoRepository implements TodoRepositoryInterface
{
    public function __construct(
        protected Todo $model
    ) {}

    public function all(): Collection
    {
        return $this->model
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getAllGroupedByType(): Collection
    {
        return $this->model
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('type');
    }

    public function findById(int $id): ?Todo
    {
        return $this->model
            ->with('user')
            ->find($id);
    }

    public function getByUserId(int $userId): Collection
    {
        return $this->model
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function create(array $data): Todo
    {
        return $this->model->create($data);
    }

    public function update(Todo $todo, array $data): bool
    {
        return $todo->update($data);
    }

    public function delete(Todo $todo): bool
    {
        return $todo->delete();
    }

    public function isOwner(Todo $todo, int $userId): bool
    {
        return $todo->user_id === $userId;
    }
}
