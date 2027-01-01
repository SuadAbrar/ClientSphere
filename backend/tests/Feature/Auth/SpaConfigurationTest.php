<?php

namespace Tests\Feature\Auth;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Tests\TestCase;

class SpaConfigurationTest extends TestCase
{
    public function test_sanctum_stateful_middleware_is_registered_for_api_routes(): void
    {
        $middlewareGroups = app(Kernel::class)->getMiddlewareGroups();

        $this->assertArrayHasKey('api', $middlewareGroups);
        $this->assertContains(
            EnsureFrontendRequestsAreStateful::class,
            $middlewareGroups['api'],
        );
    }

    public function test_sanctum_uses_the_web_session_guard(): void
    {
        $this->assertSame(['web'], config('sanctum.guard'));
        $this->assertIsArray(config('sanctum.stateful'));
    }

    public function test_csrf_cookie_endpoint_is_available(): void
    {
        $this->assertTrue(Route::has('sanctum.csrf-cookie'));

        $this->get('/sanctum/csrf-cookie')
            ->assertNoContent()
            ->assertCookie('XSRF-TOKEN');
    }

    public function test_cors_allows_credentials_without_wildcard_origin(): void
    {
        $this->assertTrue((bool) config('cors.supports_credentials'));
        $this->assertNotContains('*', config('cors.allowed_origins'));
        $this->assertContains('api/*', config('cors.paths'));
        $this->assertContains('sanctum/csrf-cookie', config('cors.paths'));
    }

    public function test_session_cookie_uses_http_only_and_configured_same_site(): void
    {
        $this->assertTrue((bool) config('session.http_only'));
        $this->assertContains(config('session.same_site'), ['lax', 'strict', 'none', null]);
    }
}
