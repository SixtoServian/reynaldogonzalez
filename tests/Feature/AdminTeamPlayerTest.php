<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\Team;
use App\Models\TeamPlayer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTeamPlayerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_assign_a_player_to_a_team(): void
    {
        $admin = User::factory()->create();
        $team = Team::factory()->create();
        $player = Player::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.teams.players.store', $team), [
            'player_id' => $player->id,
            'number' => 7,
            'position' => 'Armadora',
            'is_active' => '1',
            'sort_order' => 2,
        ]);

        $response->assertRedirect(route('admin.teams.players.index', $team));
        $this->assertDatabaseHas('team_player', [
            'team_id' => $team->id,
            'player_id' => $player->id,
            'number' => 7,
            'position' => 'Armadora',
            'is_active' => 1,
            'sort_order' => 2,
        ]);
    }

    public function test_the_same_player_cannot_be_assigned_twice_to_a_team(): void
    {
        $admin = User::factory()->create();
        $player = Player::factory()->create();
        $teamPlayer = TeamPlayer::factory()->create(['player_id' => $player->id]);

        $response = $this->actingAs($admin)->post(route('admin.teams.players.store', $teamPlayer->team), [
            'player_id' => $player->id,
            'is_active' => '1',
            'sort_order' => 0,
        ]);

        $response->assertSessionHasErrors('player_id');
        $this->assertDatabaseCount('team_player', 1);
    }

    public function test_admin_can_edit_and_deactivate_a_team_membership(): void
    {
        $admin = User::factory()->create();
        $teamPlayer = TeamPlayer::factory()->create(['number' => 3]);

        $response = $this->actingAs($admin)->put(
            route('admin.teams.players.update', [$teamPlayer->team, $teamPlayer]),
            [
                'player_id' => $teamPlayer->player_id,
                'number' => 9,
                'position' => 'Central',
                'is_active' => '1',
                'sort_order' => 4,
            ],
        );

        $response->assertRedirect(route('admin.teams.players.index', $teamPlayer->team));
        $this->assertDatabaseHas('team_player', [
            'id' => $teamPlayer->id,
            'number' => 9,
            'position' => 'Central',
            'sort_order' => 4,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.teams.players.toggle', [$teamPlayer->team, $teamPlayer]))
            ->assertRedirect();

        $this->assertFalse($teamPlayer->fresh()->is_active);
    }
}
