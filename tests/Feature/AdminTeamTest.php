<?php

namespace Tests\Feature;

use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTeamTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_team(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.teams.store'), [
            'name' => 'Sub-16',
            'photo_url' => 'https://example.com/sub16.jpg',
            'is_active' => '1',
            'sort_order' => 2,
        ]);

        $response->assertRedirect(route('admin.teams.index'));
        $this->assertDatabaseHas('teams', [
            'name' => 'Sub-16',
            'photo_url' => 'https://example.com/sub16.jpg',
            'is_active' => 1,
            'sort_order' => 2,
            'created_by' => $admin->id,
        ]);
    }

    public function test_admin_can_edit_a_team(): void
    {
        $admin = User::factory()->create();
        $team = Team::factory()->create(['name' => 'Original']);

        $response = $this->actingAs($admin)->put(route('admin.teams.update', $team), [
            'name' => 'Actualizado',
            'is_active' => '1',
            'sort_order' => 4,
        ]);

        $response->assertRedirect(route('admin.teams.index'));
        $this->assertDatabaseHas('teams', [
            'id' => $team->id,
            'name' => 'Actualizado',
            'sort_order' => 4,
            'updated_by' => $admin->id,
        ]);
    }

    public function test_admin_can_toggle_a_team_status(): void
    {
        $admin = User::factory()->create();
        $team = Team::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.teams.toggle', $team))
            ->assertRedirect();

        $this->assertFalse($team->fresh()->is_active);
    }
}
