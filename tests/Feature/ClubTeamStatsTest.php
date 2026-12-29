<?php

namespace Tests\Feature;

use App\Models\MatchGame;
use App\Models\Player;
use App\Models\Team;
use App\Models\TeamPlayer;
use App\Models\Tournament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClubTeamStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_team_statistics_page_shows_only_authorized_players_and_computes_totals(): void
    {
        $team = Team::factory()->create(['name' => 'Sub-16', 'is_active' => true]);
        $visiblePlayer = Player::factory()->showName()->create(['name' => 'Jugadora Visible']);
        $hiddenPlayer = Player::factory()->create(['name' => 'Jugadora Oculta']);
        $inactiveMembershipPlayer = Player::factory()->showName()->create(['name' => 'Jugadora Inactiva']);

        TeamPlayer::factory()->create([
            'team_id' => $team->id,
            'player_id' => $visiblePlayer->id,
            'number' => 7,
            'position' => 'Armadora',
        ]);
        TeamPlayer::factory()->create([
            'team_id' => $team->id,
            'player_id' => $hiddenPlayer->id,
        ]);
        TeamPlayer::factory()->inactive()->create([
            'team_id' => $team->id,
            'player_id' => $inactiveMembershipPlayer->id,
        ]);

        $currentTournament = Tournament::factory()->current()->create([
            'name' => 'Temporada 2027',
            'year' => 2027,
        ]);
        $historicalTournament = Tournament::factory()->create([
            'name' => 'Temporada 2026',
            'year' => 2026,
        ]);

        $team->tournaments()->attach($currentTournament, ['position' => null]);
        $team->tournaments()->attach($historicalTournament, ['position' => 1]);

        MatchGame::factory()->playedWin()->create([
            'team_id' => $team->id,
            'tournament_id' => $historicalTournament->id,
            'opponent' => 'Rival ganado',
        ]);
        MatchGame::factory()->playedLoss()->create([
            'team_id' => $team->id,
            'tournament_id' => $historicalTournament->id,
            'opponent' => 'Rival perdido',
        ]);
        MatchGame::factory()->create([
            'team_id' => $team->id,
            'opponent' => 'Rival futuro',
        ]);

        $response = $this->get(route('club.team-stats.show', $team));

        $response->assertOk();
        $response->assertSee('Sub-16');
        $response->assertSee($visiblePlayer->name);
        $response->assertSee('Armadora');
        $response->assertDontSee($hiddenPlayer->name);
        $response->assertDontSee($inactiveMembershipPlayer->name);
        $response->assertSee('Rival ganado');
        $response->assertSee('Rival perdido');
        $response->assertDontSee('Rival futuro');
        $response->assertSee('Temporada 2027');
        $response->assertSee('Temporada 2026');
        $response->assertSee('1º');
        $response->assertViewHas('playedCount', 2);
        $response->assertViewHas('wonCount', 1);
        $response->assertViewHas('lostCount', 1);
        $response->assertViewHas('players', fn ($players): bool => $players->count() === 1);
    }

    public function test_inactive_team_statistics_page_is_not_found(): void
    {
        $team = Team::factory()->inactive()->create();

        $this->get(route('club.team-stats.show', $team))->assertNotFound();
    }

    public function test_cis_home_links_each_team_to_its_statistics_page(): void
    {
        $team = Team::factory()->create(['is_active' => true]);

        $this->get(route('club.index'))
            ->assertOk()
            ->assertSee(route('club.team-stats.show', $team), false);
    }
}
