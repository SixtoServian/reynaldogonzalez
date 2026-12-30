<?php

namespace Tests\Feature;

use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTournamentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_tournament_with_teams_and_positions(): void
    {
        $admin = User::factory()->create();
        $teamOne = Team::factory()->create();
        $teamTwo = Team::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.tournaments.store'), [
            'name' => 'Temporada 2028',
            'year' => 2028,
            'is_current' => '1',
            'description' => 'Nuevo campeonato.',
            'sort_order' => 1,
            'teams' => [$teamOne->id, $teamTwo->id],
            'positions' => [
                $teamOne->id => 1,
                $teamTwo->id => 3,
            ],
        ]);

        $response->assertRedirect(route('admin.tournaments.index'));
        $tournament = Tournament::query()->where('name', 'Temporada 2028')->firstOrFail();

        $this->assertDatabaseHas('tournaments', [
            'id' => $tournament->id,
            'year' => 2028,
            'is_current' => 1,
        ]);
        $this->assertDatabaseHas('tournament_team', [
            'tournament_id' => $tournament->id,
            'team_id' => $teamOne->id,
            'position' => 1,
        ]);
        $this->assertDatabaseHas('tournament_team', [
            'tournament_id' => $tournament->id,
            'team_id' => $teamTwo->id,
            'position' => 3,
        ]);
    }

    public function test_admin_can_update_tournament_teams_and_positions(): void
    {
        $admin = User::factory()->create();
        $teamOne = Team::factory()->create();
        $teamTwo = Team::factory()->create();
        $tournament = Tournament::factory()->create();
        $tournament->teams()->attach($teamOne, ['position' => 2]);

        $response = $this->actingAs($admin)->put(route('admin.tournaments.update', $tournament), [
            'name' => $tournament->name,
            'year' => $tournament->year,
            'is_current' => '0',
            'sort_order' => $tournament->sort_order,
            'teams' => [$teamTwo->id],
            'positions' => [
                $teamTwo->id => 4,
            ],
        ]);

        $response->assertRedirect(route('admin.tournaments.index'));
        $this->assertDatabaseMissing('tournament_team', [
            'tournament_id' => $tournament->id,
            'team_id' => $teamOne->id,
        ]);
        $this->assertDatabaseHas('tournament_team', [
            'tournament_id' => $tournament->id,
            'team_id' => $teamTwo->id,
            'position' => 4,
        ]);
    }
}
