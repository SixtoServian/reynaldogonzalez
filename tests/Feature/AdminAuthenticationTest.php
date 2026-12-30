<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_and_is_not_indexable(): void
    {
        $response = $this->get('/logincampus');

        $response->assertOk();
        $response->assertSee('Panel de administración');
        $response->assertSee('noindex, nofollow', false);
    }

    public function test_active_admin_can_log_in(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
        ]);

        $response = $this->post('/logincampus', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_admin_with_temporary_password_is_redirected_to_password_change(): void
    {
        $user = User::factory()->mustChangePassword()->create([
            'email' => 'temporary@example.com',
        ]);

        $response = $this->post('/logincampus', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.password.edit'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_admin_cannot_log_in(): void
    {
        $user = User::factory()->inactive()->create([
            'email' => 'inactive@example.com',
        ]);

        $response = $this->post('/logincampus', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_log_out(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_the_admin_panel(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('login'));
    }

    public function test_deactivated_admin_loses_the_current_session(): void
    {
        $user = User::factory()->inactive()->create();

        $response = $this->actingAs($user)->get('/admin');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_with_temporary_password_cannot_open_the_dashboard(): void
    {
        $user = User::factory()->mustChangePassword()->create();

        $response = $this->actingAs($user)->get('/admin');

        $response->assertRedirect(route('admin.password.edit'));
    }

    public function test_public_site_has_no_login_link_or_public_registration(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('/logincampus', false);

        $this->get('/register')->assertNotFound();
    }

    public function test_login_is_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'throttle@example.com',
        ]);

        foreach (range(1, 5) as $attempt) {
            $this->post('/logincampus', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])->assertStatus(302);
        }

        $this->post('/logincampus', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }
}
