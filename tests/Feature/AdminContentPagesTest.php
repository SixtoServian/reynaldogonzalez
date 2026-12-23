<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Advertisement;
use App\Models\ContactSetting;
use App\Models\Event;
use App\Models\HeroSetting;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_content_pages_render(): void
    {
        $admin = User::factory()->create();
        $activity = Activity::factory()->create();
        $event = Event::factory()->create();
        $advertisement = Advertisement::factory()->create();
        $socialLink = SocialLink::factory()->create();
        HeroSetting::factory()->create();
        ContactSetting::factory()->create();

        $this->actingAs($admin);

        $this->get(route('admin.activities.index'))->assertOk()->assertSee('Actividades y cursos');
        $this->get(route('admin.activities.create'))->assertOk()->assertSee('Nueva actividad');
        $this->get(route('admin.activities.edit', $activity))->assertOk()->assertSee('Editar actividad');

        $this->get(route('admin.events.index'))->assertOk()->assertSee('Eventos del campus');
        $this->get(route('admin.events.create'))->assertOk()->assertSee('Nuevo evento');
        $this->get(route('admin.events.edit', $event))->assertOk()->assertSee('Editar evento');

        $this->get(route('admin.advertisements.index'))->assertOk()->assertSee('Publicidades laterales');
        $this->get(route('admin.advertisements.create'))->assertOk()->assertSee('Nueva publicidad');
        $this->get(route('admin.advertisements.edit', $advertisement))->assertOk()->assertSee('Editar publicidad');

        $this->get(route('admin.hero.edit'))->assertOk()->assertSee('Hero del campus y del CIS');
        $this->get(route('admin.contact.edit'))->assertOk()->assertSee('Informes e inscripciones');

        $this->get(route('admin.social-links.index'))->assertOk()->assertSee('Redes sociales');
        $this->get(route('admin.social-links.create'))->assertOk()->assertSee('Agregar red social');
        $this->get(route('admin.social-links.edit', $socialLink))->assertOk()->assertSee('Editar red social');
    }
}
