<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(private readonly AuditLogService $auditLog) {}

    /**
     * Attempt to authenticate an active user and establish a session.
     */
    public function login(string $email, string $password, Request $request): ?User
    {
        $user = User::query()->where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password) || ! $user->isActive()) {
            $this->auditLog->record(
                AuditAction::AuthLoginFailed,
                auditable: $user,
                metadata: ['attempted_email' => $email],
            );

            return null;
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        $this->auditLog->record(
            AuditAction::AuthLoginSucceeded,
            actor: $user,
            auditable: $user,
        );

        return $user;
    }

    /**
     * End the current authenticated session.
     */
    public function logout(Request $request): void
    {
        $user = $request->user();

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($user instanceof User) {
            $this->auditLog->record(
                AuditAction::AuthLogout,
                actor: $user,
                auditable: $user,
            );
        }
    }
}
