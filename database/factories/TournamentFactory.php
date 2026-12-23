<?php

namespace Database\Factories;

use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tournament>
 */
class TournamentFactory extends Factory
{
    protected $model = Tournament::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Torneo '.fake()->word(),
            'year' => (int) now()->format('Y'),
            'is_current' => false,
            'description' => null,
            'sort_order' => 0,
        ];
    }

    public function current(): static
    {
        return $this->state(fn (): array => [
            'is_current' => true,
        ]);
    }
}
