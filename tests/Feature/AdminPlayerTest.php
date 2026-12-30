<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPlayerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_player_with_public_name_authorized(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.players.store'), [
            'name' => 'Jugadora Demo',
            'show_name' => '1',
        ]);

        $response->assertRedirect(route('admin.players.index'));
        $this->assertDatabaseHas('players', [
            'name' => 'Jugadora Demo',
            'show_name' => 1,
        ]);
    }

    public function test_admin_can_update_a_player_and_hide_the_name(): void
    {
        $admin = User::factory()->create();
        $player = Player::factory()->showName()->create(['name' => 'Original']);

        $response = $this->actingAs($admin)->put(route('admin.players.update', $player), [
            'name' => 'Actualizada',
            'show_name' => '0',
        ]);

        $response->assertRedirect(route('admin.players.index'));
        $this->assertDatabaseHas('players', [
            'id' => $player->id,
            'name' => 'Actualizada',
            'show_name' => 0,
        ]);
    }
}
