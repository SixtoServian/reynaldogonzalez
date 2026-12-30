<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Advertisement;
use App\Models\ContactSetting;
use App\Models\Event;
use App\Models\HeroSetting;
use App\Models\MatchGame;
use App\Models\Player;
use App\Models\Post;
use App\Models\SocialLink;
use App\Models\Team;
use App\Models\TeamPlayer;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_content_pages_render(): void
    {
        $admin = User::factory()->create();
        $activity = Activity::factory()->create();
        $event = Event::factory()->create();
        $advertisement = Advertisement::factory()->create();
        $socialLink = SocialLink::factory()->create();
        $team = Team::factory()->create();
        $post = Post::factory()->create();
        $matchGame = MatchGame::factory()->create();
        $player = Player::factory()->create();
        $teamPlayer = TeamPlayer::factory()->create(['team_id' => $team->id]);
        $tournament = Tournament::factory()->create();
        HeroSetting::factory()->create();
        ContactSetting::factory()->create();

        $this->actingAs($admin);

        $this->get(route('admin.activities.index'))->assertOk()->assertSee('Actividades y cursos');
        $this->get(route('admin.activities.create'))->assertOk()->assertSee('Nueva actividad');
        $this->get(route('admin.activities.edit', $activity))->assertOk()->assertSee('Editar actividad');

        $this->get(route('admin.events.index'))->assertOk()->assertSee('Eventos del campus');
        $this->get(route('admin.events.create'))->assertOk()->assertSee('Nuevo evento');
        $this->get(route('admin.events.edit', $event))->assertOk()->assertSee('Editar evento');

        $this->get(route('admin.teams.index'))->assertOk()->assertSee('Equipos del club');
        $this->get(route('admin.teams.create'))->assertOk()->assertSee('Nuevo equipo');
        $this->get(route('admin.teams.edit', $team))->assertOk()->assertSee('Editar equipo');

        $this->get(route('admin.posts.index'))->assertOk()->assertSee('Actualidad del club');
        $this->get(route('admin.posts.create'))->assertOk()->assertSee('Nueva publicación');
        $this->get(route('admin.posts.edit', $post))->assertOk()->assertSee('Editar publicación');

        $this->get(route('admin.players.index'))->assertOk()->assertSee('Jugadores');
        $this->get(route('admin.players.create'))->assertOk()->assertSee('Nuevo jugador');
        $this->get(route('admin.players.edit', $player))->assertOk()->assertSee('Editar jugador');

        $this->get(route('admin.teams.players.index', $team))->assertOk()->assertSee('Jugadores de');
        $this->get(route('admin.teams.players.create', $team))->assertOk()->assertSee('Asignar jugador');
        $this->get(route('admin.teams.players.edit', [$team, $teamPlayer]))->assertOk()->assertSee('Editar ficha');

        $this->get(route('admin.tournaments.index'))->assertOk()->assertSee('Campeonatos');
        $this->get(route('admin.tournaments.create'))->assertOk()->assertSee('Nuevo campeonato');
        $this->get(route('admin.tournaments.edit', $tournament))->assertOk()->assertSee('Editar campeonato');

        $this->get(route('admin.matches.index'))->assertOk()->assertSee('Partidos del club');
        $this->get(route('admin.matches.create'))->assertOk()->assertSee('Nuevo partido');
        $this->get(route('admin.matches.edit', $matchGame))->assertOk()->assertSee('Editar partido');

        $this->get(route('admin.advertisements.index'))->assertOk()->assertSee('Publicidades laterales');
        $this->get(route('admin.advertisements.create'))->assertOk()->assertSee('Nueva publicidad');
        $this->get(route('admin.advertisements.edit', $advertisement))->assertOk()->assertSee('Editar publicidad');

        $this->get(route('admin.hero.edit'))->assertOk()->assertSee('Hero del campus y del CIS');
        $this->get(route('admin.contact.edit'))->assertOk()->assertSee('Informes e inscripciones');

        $this->get(route('admin.social-links.index'))->assertOk()->assertSee('Redes sociales');
        $this->get(route('admin.social-links.create'))->assertOk()->assertSee('Agregar red social');
        $this->get(route('admin.social-links.edit', $socialLink))->assertOk()->assertSee('Editar red social');
        $this->get(route('admin.audit.index'))->assertOk()->assertSee('Auditoría de cambios');
    }
}
