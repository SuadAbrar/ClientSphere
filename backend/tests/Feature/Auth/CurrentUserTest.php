<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurrentUserTest extends TestCase
{
    use RefreshDatabase;

    private function stateful(): static
    {
        return $this->withHeader('Origin', 'http://localhost');
    }

    public function test_authenticated_user_can_retrieve_their_information(): void
    {
        $user = User::factory()->create([
            'name' => 'Portal User',
            'email' => 'portal@example.com',
        ]);

        $this->stateful()->actingAs($user)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'User retrieved successfully')
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.name', 'Portal User')
            ->assertJsonPath('data.email', 'portal@example.com')
            ->assertJsonPath('data.status', User::STATUS_ACTIVE)
            ->assertJsonPath('data.roles', [])
            ->assertJsonPath('data.permissions', [])
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'name',
                    'email',
                    'email_verified_at',
                    'status',
                    'roles',
                    'permissions',
                    'created_at',
                    'updated_at',
                ],
            ]);
    }

    public function test_unauthenticated_user_cannot_retrieve_current_user(): void
    {
        $this->stateful()->getJson('/api/v1/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthenticated.')
            ->assertJsonPath('errors', []);
    }

    public function test_current_user_response_excludes_sensitive_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->stateful()->actingAs($user)
            ->getJson('/api/v1/auth/me')
            ->assertOk();

        $data = $response->json('data');

        $this->assertIsArray($data);
        $this->assertArrayNotHasKey('password', $data);
        $this->assertArrayNotHasKey('remember_token', $data);
        $this->assertArrayNotHasKey('access_token', $data);
        $this->assertArrayNotHasKey('token', $data);
    }
}
