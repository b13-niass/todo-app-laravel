<?php

namespace App\Contracts\Services;

use App\Models\User;

interface AuthServiceInterface
{
    public function authenticate(array $credentials): bool;
    public function register(array $data): User;
    public function logout(): void;
}
