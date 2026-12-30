<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Attempt to authenticate an active user and establish a session.
     */
    public function login(string $email, string $password, Request $request): ?User
    {
        $user = User::query()->where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password) || ! $user->isActive()) {
            return null;
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return $user;
    }

    /**
     * End the current authenticated session.
     */
    public function logout(Request $request): void
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
