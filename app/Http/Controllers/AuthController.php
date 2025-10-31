<?php

namespace App\Http\Controllers;

use App\Contracts\Services\AuthServiceInterface;
use App\Http\Requests\Auth\SignInRequest;
use App\Http\Requests\Auth\SignUpRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * @param AuthServiceInterface $authService
     */
    public function __construct(
        protected AuthServiceInterface $authService
    ) {}

    public function showSignIn(): View|RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.sign-in');
    }

    public function signIn(SignInRequest $request): RedirectResponse
    {
        if ($this->authService->authenticate($request->validated())) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard')
                ->with('success', 'Welcome back!');
        }

        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->onlyInput('email');
    }

    public function showSignUp(): View|RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.sign-up');
    }


    public function signUp(SignUpRequest $request): RedirectResponse
    {
        $this->authService->register($request->validated());

        return redirect()->route('dashboard')
            ->with('success', 'Account created successfully!');
    }


    public function signOut(Request $request): RedirectResponse
    {
        $this->authService->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('sign-in')
            ->with('success', 'You have been logged out.');
    }
}
