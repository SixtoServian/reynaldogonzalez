<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_featured_activity(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.activities.store'), [
            'title' => 'Escuelita y formativas',
            'description' => 'Iniciación deportiva.',
            'type' => 'actividad',
            'is_active' => '1',
            'is_featured_home' => '1',
            'home_order' => 1,
            'sort_order' => 2,
        ]);

        $response->assertRedirect(route('admin.activities.index'));
        $this->assertDatabaseHas('activities', [
            'title' => 'Escuelita y formativas',
            'type' => 'actividad',
            'is_active' => 1,
            'is_featured_home' => 1,
            'home_order' => 1,
            'created_by' => $admin->id,
        ]);
    }

    public function test_home_does_not_allow_more_than_four_featured_activities(): void
    {
        $admin = User::factory()->create();

        Activity::factory()
            ->count(4)
            ->featured()
            ->sequence(fn ($sequence): array => [
                'home_order' => $sequence->index + 1,
            ])
            ->create();

        $response = $this->actingAs($admin)->post(route('admin.activities.store'), [
            'title' => 'Quinta actividad',
            'type' => 'actividad',
            'is_active' => '1',
            'is_featured_home' => '1',
            'home_order' => 1,
            'sort_order' => 0,
        ]);

        $response->assertSessionHasErrors('is_featured_home');
        $this->assertDatabaseMissing('activities', ['title' => 'Quinta actividad']);
    }

    public function test_admin_can_update_an_activity(): void
    {
        $admin = User::factory()->create();
        $activity = Activity::factory()->featured()->create([
            'title' => 'Original',
            'home_order' => 2,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.activities.update', $activity), [
            'title' => 'Actualizada',
            'type' => 'actividad',
            'is_active' => '1',
            'is_featured_home' => '0',
            'sort_order' => 5,
        ]);

        $response->assertRedirect(route('admin.activities.index'));
        $this->assertDatabaseHas('activities', [
            'id' => $activity->id,
            'title' => 'Actualizada',
            'is_featured_home' => 0,
            'home_order' => null,
            'updated_by' => $admin->id,
        ]);
    }

    public function test_admin_can_toggle_activity_status(): void
    {
        $admin = User::factory()->create();
        $activity = Activity::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.activities.toggle', $activity))
            ->assertRedirect();

        $this->assertFalse($activity->fresh()->is_active);
    }
}
