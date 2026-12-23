<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_password_page(): void
    {
        $this->get(route('admin.password.edit'))->assertRedirect(route('login'));
    }

    public function test_admin_can_change_password(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('admin.password.update'), [
            'current_password' => 'password',
            'password' => 'NuevaClaveSegura2026!',
            'password_confirmation' => 'NuevaClaveSegura2026!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertTrue(Hash::check('NuevaClaveSegura2026!', $user->fresh()->password));
        $this->assertFalse($user->fresh()->must_change_password);
    }

    public function test_password_change_rejects_incorrect_current_password(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('admin.password.update'), [
            'current_password' => 'incorrect',
            'password' => 'NuevaClaveSegura2026!',
            'password_confirmation' => 'NuevaClaveSegura2026!',
        ]);

        $response->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_password_change_rejects_weak_password(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('admin.password.update'), [
            'current_password' => 'password',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_dashboard_shows_password_change_link(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Cambiar contraseña');
    }
}
