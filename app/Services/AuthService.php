<?php

namespace App\Services;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Contracts\Services\AuthServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class AuthService implements AuthServiceInterface
{

    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function authenticate(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }

    public function register(array $data): User
    {
        $user = $this->userRepository->create($data);

        Auth::login($user);

        return $user;
    }

    public function logout(): void
    {
        Auth::logout();
    }
}
