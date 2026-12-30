<?php

namespace Database\Factories;

use App\Models\MatchGame;
use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchGame>
 */
class MatchGameFactory extends Factory
{
    protected $model = MatchGame::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'team_id' => Team::factory(),
            'tournament_id' => null,
            'opponent' => fake()->company(),
            'played_at' => now()->addWeek(),
            'location' => 'Campus de Vóley',
            'status' => 'scheduled',
            'result' => null,
            'notes' => null,
            'created_by' => null,
            'updated_by' => null,
        ];
    }

    public function playedWin(): static
    {
        return $this->state(fn (): array => [
            'played_at' => now()->subWeek(),
            'status' => 'played',
            'result' => 'win',
        ]);
    }

    public function playedLoss(): static
    {
        return $this->state(fn (): array => [
            'played_at' => now()->subMonth(),
            'status' => 'played',
            'result' => 'loss',
        ]);
    }
}
