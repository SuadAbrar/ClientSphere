<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    private function stateful(): static
    {
        return $this->withHeader('Origin', 'http://localhost');
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->stateful()->actingAs($user)
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Logged out successfully')
            ->assertJsonPath('data', null);

        $this->assertGuest('web');
    }

    public function test_previous_session_cannot_access_protected_endpoints_after_logout(): void
    {
        User::factory()->create(['email' => 'session@example.com']);

        $login = $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'session@example.com',
            'password' => 'password',
        ])->assertOk();

        $cookieName = (string) config('session.cookie');
        $sessionCookie = $login->getCookie($cookieName, false)?->getValue();
        $this->assertNotNull($sessionCookie);

        $this->stateful()
            ->withUnencryptedCookie($cookieName, $sessionCookie)
            ->getJson('/api/v1/auth/me')
            ->assertOk();

        $this->stateful()
            ->withUnencryptedCookie($cookieName, $sessionCookie)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        // Simulate a new HTTP request with fresh auth guards.
        $this->app['auth']->forgetGuards();

        $this->stateful()
            ->withUnencryptedCookie($cookieName, $sessionCookie)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_unauthenticated_user_cannot_logout(): void
    {
        $this->stateful()->postJson('/api/v1/auth/logout')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthenticated.')
            ->assertJsonPath('errors', []);
    }
}
