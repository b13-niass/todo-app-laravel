<?php

namespace App\Contracts\Repositories;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Collection;

interface TodoRepositoryInterface
{
    public function all(): Collection;
    public function getAllGroupedByType(): Collection;
    public function findById(int $id): ?Todo;
    public function getByUserId(int $userId): Collection;
    public function create(array $data): Todo;
    public function update(Todo $todo, array $data): bool;
    public function delete(Todo $todo): bool;
    public function isOwner(Todo $todo, int $userId): bool;
}
