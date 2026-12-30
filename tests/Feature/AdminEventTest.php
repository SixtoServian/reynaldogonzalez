<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_an_event(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.events.store'), [
            'title' => 'Torneo de verano',
            'starts_at' => '2027-01-17 09:00:00',
            'location' => 'Campus de Vóley',
            'is_active' => '1',
            'sort_order' => 2,
        ]);

        $response->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', [
            'title' => 'Torneo de verano',
            'location' => 'Campus de Vóley',
            'is_active' => 1,
            'created_by' => $admin->id,
        ]);
    }

    public function test_admin_can_edit_an_event(): void
    {
        $admin = User::factory()->create();
        $event = Event::factory()->create(['title' => 'Original']);

        $response = $this->actingAs($admin)->put(route('admin.events.update', $event), [
            'title' => 'Actualizado',
            'starts_at' => '2027-02-01 18:30:00',
            'is_active' => '1',
            'sort_order' => 1,
        ]);

        $response->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Actualizado',
            'updated_by' => $admin->id,
        ]);
    }

    public function test_admin_can_toggle_event_status(): void
    {
        $admin = User::factory()->create();
        $event = Event::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.events.toggle', $event))
            ->assertRedirect();

        $this->assertFalse($event->fresh()->is_active);
    }
}
