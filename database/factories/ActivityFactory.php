<?php

namespace Database\Factories;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'image_url' => null,
            'type' => 'actividad',
            'is_active' => true,
            'is_featured_home' => false,
            'home_order' => null,
            'sort_order' => 0,
            'starts_at' => null,
            'schedule' => null,
            'location' => null,
            'capacity' => null,
            'price' => null,
            'registration_open' => false,
            'created_by' => null,
            'updated_by' => null,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (): array => [
            'is_featured_home' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => [
            'is_active' => false,
        ]);
    }

    public function course(): static
    {
        return $this->state(fn (): array => [
            'type' => 'curso',
            'starts_at' => now()->addMonth(),
        ]);
    }
}
