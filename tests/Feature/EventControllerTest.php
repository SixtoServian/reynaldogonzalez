<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_page_lists_active_events_in_date_order_and_marks_past_events(): void
    {
        $past = Event::factory()->past()->create(['title' => 'Evento pasado']);
        $future = Event::factory()->create([
            'title' => 'Evento futuro',
            'starts_at' => now()->addMonth(),
        ]);
        $inactive = Event::factory()->inactive()->create(['title' => 'Evento oculto']);

        $response = $this->get(route('events.index'));

        $response->assertOk();
        $response->assertSeeInOrder([$past->title, $future->title]);
        $response->assertSee('Finalizado');
        $response->assertDontSee($inactive->title);
    }
}
