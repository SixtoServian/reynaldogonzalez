<?php

namespace Tests\Feature;

use App\Models\Activity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_page_lists_only_active_activities_with_external_images(): void
    {
        $active = Activity::factory()->create([
            'title' => 'Escuelita y formativas',
            'image_url' => 'https://example.com/escuelita.jpg',
        ]);
        $inactive = Activity::factory()->inactive()->create([
            'title' => 'Actividad oculta',
        ]);

        $response = $this->get(route('activities.index'));

        $response->assertOk();
        $response->assertSee('Escuelita y formativas');
        $response->assertSee('https://example.com/escuelita.jpg', false);
        $response->assertSee('id="actividad-'.$active->id.'"', false);
        $response->assertDontSee($inactive->title);
    }

    public function test_activity_page_distinguishes_open_courses(): void
    {
        Activity::factory()->course()->create([
            'title' => 'Clínica de vóley',
            'registration_open' => true,
        ]);

        $response = $this->get(route('activities.index'));

        $response->assertOk();
        $response->assertSee('Clínica de vóley');
        $response->assertSee('Inscripción abierta');
        $response->assertSee('gal-card--curso', false);
    }
}
