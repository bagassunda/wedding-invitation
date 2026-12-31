<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_require_login_and_old_addresses_are_closed(): void
    {
        foreach (['/admin', '/admin/login', '/admin/events', '/login', '/logout'] as $path) {
            $this->get($path)->assertNotFound();
        }
        foreach (Route::getRoutes() as $route) {
            if (str_starts_with($route->getName() ?? '', 'admin.')) {
                $this->assertContains('auth', $route->middleware());
                $this->assertStringStartsWith(config('app.admin_path'), $route->uri());
            }
        }
        $this->get(route('admin.events.index'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->assertHeader('Referrer-Policy', 'no-referrer');
        $this->get('/')->assertDontSee(config('app.admin_path'));
    }

    public function test_admin_session_can_sign_in_and_sign_out(): void
    {
        $admin = User::factory()->create();
        $this->post(route('login'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.events.index'))->assertOk();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('admin.events.index'))->assertRedirect(route('login'));
    }

    public function test_login_rate_limiter_is_applied_to_invalid_form_submissions(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->postJson(route('login'), [])->assertUnprocessable();
        }
        $this->postJson(route('login'), [])->assertTooManyRequests();
    }

    public function test_administrator_creation_requires_private_interactive_input(): void
    {
        $password = fake()->password(20, 25);
        $this->artisan('admin:create')->expectsQuestion('Email admin', 'owner@example.com')
            ->expectsQuestion('Kata sandi (minimal 12 karakter)', $password)
            ->expectsQuestion('Ulangi kata sandi', $password)
            ->assertSuccessful();
        $this->assertTrue(Hash::check($password, User::sole()->password));
    }
}
