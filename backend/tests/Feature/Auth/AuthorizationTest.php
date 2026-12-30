<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function stateful(): static
    {
        return $this->withHeader('Origin', 'http://localhost');
    }

    public function test_protected_endpoints_reject_unauthenticated_requests(): void
    {
        $this->stateful()->getJson('/api/v1/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);

        $this->stateful()->postJson('/api/v1/auth/logout')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_public_health_endpoint_remains_accessible(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.version', 'v1');
    }

    public function test_authenticated_user_can_access_protected_endpoint(): void
    {
        $user = User::factory()->create();

        $this->stateful()->actingAs($user)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id);
    }

    public function test_disabled_account_session_is_invalidated_on_protected_request(): void
    {
        $user = User::factory()->create();

        $this->stateful()->actingAs($user);
        $user->update(['status' => User::STATUS_DISABLED]);

        $this->stateful()->getJson('/api/v1/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthenticated.');

        $this->assertGuest('web');
    }

    public function test_inactive_account_session_is_invalidated_on_protected_request(): void
    {
        $user = User::factory()->create();

        $this->stateful()->actingAs($user);
        $user->update(['status' => User::STATUS_INACTIVE]);

        $this->stateful()->getJson('/api/v1/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);

        $this->assertGuest('web');
    }
}
