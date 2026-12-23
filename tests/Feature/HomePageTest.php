<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Advertisement;
use App\Models\ContactSetting;
use App\Models\Event;
use App\Models\HeroSetting;
use App\Models\Media;
use App\Models\SocialLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_campus_sections_and_approved_navigation(): void
    {
        $logo = Media::factory()->create();
        $background = Media::factory()->create();

        HeroSetting::factory()->create([
            'campus_hero_logo_media_id' => $logo->id,
            'campus_hero_background_media_id' => $background->id,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Campus de Vóley');
        $response->assertSee($logo->url());
        $response->assertSee($background->url());

        preg_match('/<nav[^>]*id="nav"[^>]*>(.*?)<\/nav>/s', $response->getContent(), $matches);

        $this->assertNotEmpty($matches[1] ?? null);
        $this->assertStringContainsString('Inicio', $matches[1]);
        $this->assertStringContainsString('Actividades', $matches[1]);
        $this->assertStringContainsString('Eventos', $matches[1]);
        $this->assertStringContainsString('Contacto', $matches[1]);
        $this->assertStringNotContainsString('Inscribite', $matches[1]);
        $this->assertStringNotContainsString('Club Independencia Star', $matches[1]);
    }

    public function test_home_shows_contact_data_owner_cv_and_social_links(): void
    {
        $ownerPhoto = Media::factory()->create();
        $cv = Media::factory()->create([
            'path' => 'media/site/cv-reynaldo.pdf',
            'original_name' => 'cv-reynaldo.pdf',
            'mime' => 'application/pdf',
            'width' => null,
            'height' => null,
        ]);

        ContactSetting::factory()->create([
            'owner_name' => 'Reynaldo González',
            'owner_photo_media_id' => $ownerPhoto->id,
            'cv_media_id' => $cv->id,
            'email' => 'informes@example.com',
            'phone' => '+54 9 3704 000 000',
            'whatsapp' => '+54 9 3704 111 111',
            'address' => 'Formosa, Argentina',
        ]);

        SocialLink::factory()->create([
            'platform' => 'instagram',
            'label' => 'Instagram',
            'url' => 'https://instagram.com/campus',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Reynaldo González');
        $response->assertSee('informes@example.com');
        $response->assertSee('https://wa.me/5493704111111');
        $response->assertSee('Formosa, Argentina');
        $response->assertSee('https://instagram.com/campus', false);
        $response->assertSee('href="'.$cv->url().'"', false);
    }

    public function test_home_shows_only_four_active_featured_activities(): void
    {
        Activity::factory()
            ->count(5)
            ->featured()
            ->sequence(fn ($sequence): array => [
                'title' => "Actividad {$sequence->index}",
                'home_order' => $sequence->index + 1,
            ])
            ->create();

        $inactive = Activity::factory()
            ->featured()
            ->inactive()
            ->create([
                'title' => 'Actividad inactiva',
                'home_order' => 0,
            ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Actividad 0');
        $response->assertSee('Actividad 1');
        $response->assertSee('Actividad 2');
        $response->assertSee('Actividad 3');
        $response->assertDontSee('Actividad 4');
        $response->assertDontSee($inactive->title);
    }

    public function test_home_shows_only_upcoming_active_events(): void
    {
        $past = Event::factory()->past()->create(['title' => 'Evento pasado']);
        $inactive = Event::factory()->inactive()->create(['title' => 'Evento inactivo']);
        $upcoming = Event::factory()->create(['title' => 'Evento próximo']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($upcoming->title);
        $response->assertDontSee($past->title);
        $response->assertDontSee($inactive->title);
    }

    public function test_club_placeholder_page_renders_from_home_link(): void
    {
        $response = $this->get('/club');

        $response->assertOk();
        $response->assertSee('Club Independencia Star');
        $response->assertSee('Volver al campus');
    }

    public function test_home_activity_cards_show_images_actions_and_page_links(): void
    {
        $activity = Activity::factory()->featured()->create([
            'title' => 'Actividad con imagen',
            'image_url' => 'https://example.com/actividad.jpg',
            'home_order' => 1,
        ]);

        Activity::factory()->featured()->course()->create([
            'title' => 'Curso abierto',
            'registration_open' => true,
            'home_order' => 2,
        ]);

        Event::factory()->create(['title' => 'Evento visible']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('https://example.com/actividad.jpg', false);
        $response->assertSee('Ver más →');
        $response->assertSee('Anotarme →');
        $response->assertSee('href="'.route('activities.index').'#actividad-'.$activity->id.'"', false);
        $response->assertSee('href="'.route('activities.index').'"', false);
        $response->assertSee('href="'.route('events.index').'"', false);
        $response->assertSee('Ver todos los eventos →');
    }

    public function test_home_shows_only_active_and_current_advertisements(): void
    {
        $active = Advertisement::factory()->create(['title' => 'Anuncio activo']);
        $expired = Advertisement::factory()->expired()->create(['title' => 'Anuncio vencido']);
        $inactive = Advertisement::factory()->inactive()->create(['title' => 'Anuncio inactivo']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($active->title);
        $response->assertDontSee($expired->title);
        $response->assertDontSee($inactive->title);
    }
}
