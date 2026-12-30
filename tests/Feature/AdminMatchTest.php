<?php

namespace Tests\Feature;

use App\Models\MatchGame;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_scheduled_match(): void
    {
        $admin = User::factory()->create();
        $team = Team::factory()->create();
        $tournament = Tournament::factory()->current()->create();

        $response = $this->actingAs($admin)->post(route('admin.matches.store'), [
            'team_id' => $team->id,
            'tournament_id' => $tournament->id,
            'opponent' => 'Club San Martín',
            'played_at' => '2027-01-17 09:00:00',
            'location' => 'Campus de Vóley',
            'status' => 'scheduled',
            'result' => '',
            'notes' => '',
        ]);

        $response->assertRedirect(route('admin.matches.index'));
        $this->assertDatabaseHas('matches', [
            'team_id' => $team->id,
            'tournament_id' => $tournament->id,
            'opponent' => 'Club San Martín',
            'status' => 'scheduled',
            'result' => null,
            'created_by' => $admin->id,
        ]);
    }

    public function test_a_played_match_requires_a_result(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.matches.store'), [
            'team_id' => Team::factory()->create()->id,
            'opponent' => 'Club San Martín',
            'played_at' => '2026-12-20 09:00:00',
            'status' => 'played',
            'result' => '',
        ]);

        $response->assertSessionHasErrors('result');
        $this->assertDatabaseCount('matches', 0);
    }

    public function test_admin_can_update_a_match_and_mark_it_played(): void
    {
        $admin = User::factory()->create();
        $match = MatchGame::factory()->create([
            'opponent' => 'Original',
            'status' => 'scheduled',
            'result' => null,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.matches.update', $match), [
            'team_id' => $match->team_id,
            'opponent' => 'Actualizado',
            'played_at' => '2026-12-20 09:00:00',
            'status' => 'played',
            'result' => 'win',
        ]);

        $response->assertRedirect(route('admin.matches.index'));
        $this->assertDatabaseHas('matches', [
            'id' => $match->id,
            'opponent' => 'Actualizado',
            'status' => 'played',
            'result' => 'win',
            'updated_by' => $admin->id,
        ]);
    }

    public function test_admin_can_cancel_and_reactivate_a_played_match_without_losing_the_result(): void
    {
        $admin = User::factory()->create();
        $match = MatchGame::factory()->playedWin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.matches.toggle', $match))
            ->assertRedirect();

        $this->assertDatabaseHas('matches', [
            'id' => $match->id,
            'status' => 'cancelled',
            'result' => 'win',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.matches.toggle', $match))
            ->assertRedirect();

        $this->assertDatabaseHas('matches', [
            'id' => $match->id,
            'status' => 'played',
            'result' => 'win',
        ]);
    }
}
