<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPasswordCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_sets_a_new_password(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
        ]);

        $this->artisan('admin:password', [
            'email' => $user->email,
            '--password' => 'NuevaClaveSegura2026!',
        ])->assertSuccessful();

        $this->assertTrue(Hash::check('NuevaClaveSegura2026!', $user->fresh()->password));
        $this->assertFalse($user->fresh()->must_change_password);
    }

    public function test_command_can_force_a_password_change(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
        ]);

        $this->artisan('admin:password', [
            'email' => $user->email,
            '--password' => 'NuevaClaveSegura2026!',
            '--temporary' => true,
        ])->assertSuccessful();

        $this->assertTrue($user->fresh()->must_change_password);
    }

    public function test_command_rejects_a_weak_password(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
        ]);

        $this->artisan('admin:password', [
            'email' => $user->email,
            '--password' => 'weak',
        ])->assertFailed();

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_command_rejects_an_unknown_admin(): void
    {
        $this->artisan('admin:password', [
            'email' => 'missing@example.com',
            '--password' => 'NuevaClaveSegura2026!',
        ])->assertFailed();
    }
}
