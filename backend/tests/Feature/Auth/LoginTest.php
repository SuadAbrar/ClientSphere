<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private function stateful(): static
    {
        return $this->withHeader('Origin', 'http://localhost');
    }

    public function test_active_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'name' => 'Staff Member',
            'email' => 'staff@example.com',
        ]);

        $response = $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'staff@example.com',
            'password' => 'password',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Login successful')
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.name', 'Staff Member')
            ->assertJsonPath('data.email', 'staff@example.com')
            ->assertJsonPath('data.status', User::STATUS_ACTIVE)
            ->assertJsonPath('data.roles', [])
            ->assertJsonPath('data.permissions', []);

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_login_response_does_not_expose_sensitive_fields(): void
    {
        $user = User::factory()->create(['email' => 'safe@example.com']);

        $response = $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'safe@example.com',
            'password' => 'password',
        ])->assertOk();

        $data = $response->json('data');

        $this->assertIsArray($data);
        $this->assertArrayNotHasKey('password', $data);
        $this->assertArrayNotHasKey('remember_token', $data);
        $this->assertArrayNotHasKey('access_token', $data);
        $this->assertArrayNotHasKey('token', $data);
        $this->assertNotNull($user);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create(['email' => 'staff@example.com']);

        $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'staff@example.com',
            'password' => 'wrong-password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Invalid credentials.')
            ->assertJsonPath('errors', []);

        $this->assertGuest('web');
    }

    public function test_unknown_email_returns_same_generic_error_as_invalid_password(): void
    {
        $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'missing@example.com',
            'password' => 'password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Invalid credentials.');

        $this->assertGuest('web');
    }

    public function test_missing_email_is_rejected(): void
    {
        $this->stateful()->postJson('/api/v1/auth/login', [
            'password' => 'password',
        ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['email']]);

        $this->assertGuest('web');
    }

    public function test_missing_password_is_rejected(): void
    {
        $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'staff@example.com',
        ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['password']]);

        $this->assertGuest('web');
    }

    public function test_inactive_account_cannot_authenticate(): void
    {
        User::factory()->inactive()->create(['email' => 'inactive@example.com']);

        $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'inactive@example.com',
            'password' => 'password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Invalid credentials.');

        $this->assertGuest('web');
    }

    public function test_disabled_account_cannot_authenticate(): void
    {
        User::factory()->disabled()->create(['email' => 'disabled@example.com']);

        $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'disabled@example.com',
            'password' => 'password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Invalid credentials.');

        $this->assertGuest('web');
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $payload = [
            'email' => 'throttled@example.com',
            'password' => 'wrong-password',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->stateful()->postJson('/api/v1/auth/login', $payload)
                ->assertUnauthorized();
        }

        $this->stateful()->postJson('/api/v1/auth/login', $payload)
            ->assertStatus(429)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Too many requests. Please try again later.')
            ->assertHeader('Retry-After');
    }
}
