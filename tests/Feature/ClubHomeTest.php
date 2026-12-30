<?php

namespace Tests\Feature;

use App\Models\Advertisement;
use App\Models\ContactSetting;
use App\Models\MatchGame;
use App\Models\Post;
use App\Models\SocialLink;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClubHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_club_home_has_the_cis_menu_without_registration_forms_or_hero_buttons(): void
    {
        $response = $this->get(route('club.index'));

        $response->assertOk();
        $response->assertSee('Secciones del Club Independencia Star', false);
        $response->assertSee('Inscribirme');
        $response->assertSee(route('club.index').'#unirse', false);
        $response->assertSee('href="'.route('home').'"', false);
        $response->assertDontSee('Inscribite');
        $response->assertDontSee('hero-cta', false);
        $response->assertDontSee('<form', false);
    }

    public function test_club_home_shows_agenda_posts_teams_statistics_contact_and_shared_ads(): void
    {
        $team = Team::factory()->create(['name' => 'Sub-16']);
        $inactiveTeam = Team::factory()->inactive()->create(['name' => 'Equipo oculto']);
        $tournament = Tournament::factory()->current()->create(['name' => 'Temporada 2027']);

        MatchGame::factory()->create([
            'team_id' => $team->id,
            'tournament_id' => $tournament->id,
            'opponent' => 'Rival futuro',
            'played_at' => now()->addWeek(),
        ]);
        MatchGame::factory()->playedWin()->create([
            'team_id' => $team->id,
            'opponent' => 'Rival ganado',
        ]);
        MatchGame::factory()->playedLoss()->create([
            'team_id' => $team->id,
            'opponent' => 'Rival perdido',
        ]);

        $activePost = Post::factory()->create(['title' => 'Novedad activa']);
        $inactivePost = Post::factory()->inactive()->create(['title' => 'Novedad oculta']);

        ContactSetting::factory()->create([
            'email' => 'club@example.com',
            'whatsapp' => '+54 9 3704 111 111',
            'address' => 'Formosa, Argentina',
            'hours' => 'Lunes a viernes de 18 a 21',
            'observations' => 'La inscripción es presencial. Traer DNI y ropa deportiva.',
        ]);
        SocialLink::factory()->create([
            'platform' => 'instagram',
            'label' => 'Instagram',
            'url' => 'https://instagram.com/cis',
        ]);
        $advertisement = Advertisement::factory()->create(['title' => 'Sponsor CIS']);

        $response = $this->get(route('club.index'));

        $response->assertOk();
        $response->assertSee('Próximos partidos');
        $response->assertSee(route('club.posts.index'), false);
        $response->assertSee('Rival futuro');
        $response->assertDontSee('Rival ganado');
        $response->assertDontSee('Rival perdido');

        $response->assertSee($activePost->title);
        $response->assertDontSee($inactivePost->title);
        $response->assertSee($team->name);
        $response->assertDontSee($inactiveTeam->name);

        $response->assertViewHas('teams', function ($teams) use ($team): bool {
            $row = $teams->firstWhere('id', $team->id);

            return $row !== null
                && $row->played_matches_count === 2
                && $row->won_matches_count === 1
                && $row->lost_matches_count === 1;
        });

        $response->assertSee('club@example.com');
        $response->assertSee('https://wa.me/5493704111111');
        $response->assertSee('Formosa, Argentina');
        $response->assertSee('Lunes a viernes de 18 a 21');
        $response->assertSee('La inscripción es presencial. Traer DNI y ropa deportiva.');
        $response->assertSee('https://instagram.com/cis', false);
        $response->assertSee($advertisement->title);
    }
}
