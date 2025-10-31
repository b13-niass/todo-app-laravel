<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TodoController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('api.auth.register');
    Route::post('/login', [AuthController::class, 'login'])->name('api.auth.login');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
        Route::get('/me', [AuthController::class, 'me'])->name('api.auth.me');
    });

    Route::apiResource('todos', TodoController::class)->names([
        'index' => 'api.todos.index',
        'store' => 'api.todos.store',
        'show' => 'api.todos.show',
        'update' => 'api.todos.update',
        'destroy' => 'api.todos.destroy',
    ]);
});

Route::get('todos-public', [TodoController::class, 'index'])->name('api.todos.public');
