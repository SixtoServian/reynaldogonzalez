<?php

namespace Database\Seeders;

use App\Models\MatchGame;
use App\Models\Player;
use App\Models\Post;
use App\Models\Team;
use App\Models\TeamPlayer;
use App\Models\Tournament;
use Illuminate\Database\Seeder;

class CisContentSeeder extends Seeder
{
    /**
     * Seed initial CIS content for local development and staging.
     */
    public function run(): void
    {
        $teams = $this->seedTeams();
        $tournaments = $this->seedTournaments();
        $this->seedTournamentEntries($teams, $tournaments);
        $this->seedMatches($teams, $tournaments);
        $this->seedPlayers($teams);
        $this->seedPosts();
    }

    /**
     * @return array<string, Team>
     */
    private function seedTeams(): array
    {
        $teams = [];

        foreach ([
            'Sub-14' => 1,
            'Sub-16' => 2,
            'Sub-18' => 3,
            'Primera División' => 4,
        ] as $name => $sortOrder) {
            $teams[$name] = Team::query()->updateOrCreate(
                ['name' => $name],
                [
                    'is_active' => true,
                    'sort_order' => $sortOrder,
                ],
            );
        }

        return $teams;
    }

    /**
     * @return array{current: Tournament, historical: Tournament}
     */
    private function seedTournaments(): array
    {
        $current = Tournament::query()->updateOrCreate(
            ['name' => 'Temporada 2027', 'year' => 2027],
            [
                'is_current' => true,
                'description' => 'Temporada oficial del Club Independencia Star.',
                'sort_order' => 1,
            ],
        );

        $historical = Tournament::query()->updateOrCreate(
            ['name' => 'Temporada 2026', 'year' => 2026],
            [
                'is_current' => false,
                'description' => 'Temporada anterior del Club Independencia Star.',
                'sort_order' => 2,
            ],
        );

        return ['current' => $current, 'historical' => $historical];
    }

    /**
     * @param  array<string, Team>  $teams
     * @param  array{current: Tournament, historical: Tournament}  $tournaments
     */
    private function seedTournamentEntries(array $teams, array $tournaments): void
    {
        $currentEntries = [];

        foreach ($teams as $team) {
            $currentEntries[$team->id] = ['position' => null];
        }

        $tournaments['current']->teams()->sync($currentEntries);

        $tournaments['historical']->teams()->sync([
            $teams['Sub-16']->id => ['position' => 1],
            $teams['Primera División']->id => ['position' => 2],
            $teams['Sub-14']->id => ['position' => 3],
            $teams['Sub-18']->id => ['position' => 4],
        ]);
    }

    /**
     * @param  array<string, Team>  $teams
     * @param  array{current: Tournament, historical: Tournament}  $tournaments
     */
    private function seedMatches(array $teams, array $tournaments): void
    {
        $matches = [
            [
                'team' => 'Sub-16',
                'opponent' => 'Club San Martín',
                'played_at' => '2027-01-17 09:00:00',
                'location' => 'Campus de Vóley',
                'status' => 'scheduled',
                'result' => null,
            ],
            [
                'team' => 'Sub-14',
                'opponent' => 'Estudiantes de Formosa',
                'played_at' => '2027-01-24 09:00:00',
                'location' => 'Campus de Vóley',
                'status' => 'scheduled',
                'result' => null,
            ],
            [
                'team' => 'Primera División',
                'opponent' => 'Sportivo Formosa',
                'played_at' => '2027-02-07 20:00:00',
                'location' => 'Gimnasio Central',
                'status' => 'scheduled',
                'result' => null,
            ],
            [
                'team' => 'Sub-18',
                'opponent' => 'Club Atlético Formosa',
                'played_at' => '2027-02-14 18:00:00',
                'location' => 'Campus de Vóley',
                'status' => 'scheduled',
                'result' => null,
            ],
            [
                'team' => 'Sub-16',
                'opponent' => 'Club San Martín',
                'played_at' => '2026-11-15 09:00:00',
                'location' => 'Campus de Vóley',
                'status' => 'played',
                'result' => 'win',
            ],
            [
                'team' => 'Sub-16',
                'opponent' => 'Estudiantes de Formosa',
                'played_at' => '2026-11-22 09:00:00',
                'location' => 'Gimnasio Central',
                'status' => 'played',
                'result' => 'loss',
            ],
            [
                'team' => 'Sub-14',
                'opponent' => 'Club San Martín',
                'played_at' => '2026-10-10 09:00:00',
                'location' => 'Campus de Vóley',
                'status' => 'played',
                'result' => 'win',
            ],
            [
                'team' => 'Primera División',
                'opponent' => 'Sportivo Formosa',
                'played_at' => '2026-11-29 20:00:00',
                'location' => 'Gimnasio Central',
                'status' => 'played',
                'result' => 'win',
            ],
        ];

        foreach ($matches as $match) {
            $team = $teams[$match['team']];
            $tournament = str_starts_with($match['played_at'], '2027')
                ? $tournaments['current']
                : $tournaments['historical'];

            MatchGame::query()->updateOrCreate(
                [
                    'team_id' => $team->id,
                    'opponent' => $match['opponent'],
                    'played_at' => $match['played_at'],
                ],
                [
                    'tournament_id' => $tournament->id,
                    'location' => $match['location'],
                    'status' => $match['status'],
                    'result' => $match['result'],
                ],
            );
        }
    }

    /**
     * @param  array<string, Team>  $teams
     */
    private function seedPlayers(array $teams): void
    {
        foreach ($teams as $team) {
            foreach ([1 => true, 2 => false] as $number => $showName) {
                $player = Player::query()->updateOrCreate(
                    ['name' => 'Jugador Demo '.$team->name.' '.$number],
                    ['show_name' => $showName],
                );

                TeamPlayer::query()->updateOrCreate(
                    ['team_id' => $team->id, 'player_id' => $player->id],
                    [
                        'number' => $number,
                        'position' => $number === 1 ? 'Armadora' : 'Central',
                        'is_active' => true,
                        'sort_order' => $number,
                    ],
                );
            }
        }
    }

    private function seedPosts(): void
    {
        $posts = [
            [
                'title' => 'Pretemporada 2027',
                'body' => 'El club inicia la preparación para la nueva temporada con entrenamientos por categoría.',
                'provider' => 'instagram',
                'external_url' => 'https://www.instagram.com/',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Torneo de verano',
                'body' => 'Se viene una nueva edición del torneo de verano en el campus.',
                'provider' => 'facebook',
                'external_url' => 'https://www.facebook.com/',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Entrenamientos del club',
                'body' => 'Mirá el resumen de los entrenamientos de las formativas y la primera división.',
                'provider' => 'youtube',
                'external_url' => 'https://www.youtube.com/',
                'published_at' => now()->subDays(8),
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['title' => $post['title']],
                $post + ['is_active' => true],
            );
        }
    }
}
