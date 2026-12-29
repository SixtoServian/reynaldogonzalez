<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Advertisement;
use App\Models\ContactSetting;
use App\Models\Event;
use App\Models\HeroSetting;
use App\Models\Media;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class HomeContentSeeder extends Seeder
{
    /**
     * Seed the initial home content for local development and the first deploy.
     */
    public function run(): void
    {
        $media = $this->seedMedia();

        HeroSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'campus_hero_logo_media_id' => $media['campus']->id,
                'campus_hero_background_media_id' => null,
                'cis_hero_logo_media_id' => null,
                'cis_hero_shield_media_id' => $media['escudo']->id,
                'cis_hero_background_media_id' => null,
            ],
        );

        ContactSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'owner_name' => 'Reynaldo González',
                'owner_photo_media_id' => $media['reynaldo']->id,
                'logo_media_id' => $media['campus']->id,
                'cv_media_id' => null,
                'email' => 'contacto@campusreynaldo.org',
                'phone' => '+54 9 3704 123 456',
                'whatsapp' => '+54 9 3704 123 456',
                'address' => 'Formosa, Argentina',
                'hours' => null,
                'observations' => 'La inscripción al Club Independencia Star se realiza de forma presencial en el campus. Escribinos para coordinar una entrevista.',
            ],
        );

        $this->seedSocialLinks();
        $this->seedActivities();
        $this->seedEvents();
        $this->seedAdvertisements($media);
    }

    /**
     * @return array<string, Media>
     */
    private function seedMedia(): array
    {
        $files = [
            'campus' => [
                'source' => resource_path('images/site/campus.jpg'),
                'path' => 'media/site/campus.jpg',
                'alt' => 'Logo del Campus de Vóley Reynaldo González',
            ],
            'escudo' => [
                'source' => resource_path('images/site/escudo.jpg'),
                'path' => 'media/site/escudo.jpg',
                'alt' => 'Escudo del Club Independencia Star',
            ],
            'reynaldo' => [
                'source' => resource_path('images/site/reynaldo.jpg'),
                'path' => 'media/site/reynaldo.jpg',
                'alt' => 'Reynaldo González, dueño del campus',
            ],
            'ad_panaderia' => [
                'source' => resource_path('images/ads/panaderia-la-espiga.png'),
                'path' => 'media/ads/panaderia-la-espiga.png',
                'alt' => 'Panadería La Espiga',
            ],
            'ad_ferreteria' => [
                'source' => resource_path('images/ads/ferreteria-torres.png'),
                'path' => 'media/ads/ferreteria-torres.png',
                'alt' => 'Ferretería Torres',
            ],
            'ad_kinesiologia' => [
                'source' => resource_path('images/ads/kinesiologia-deportiva-sur.png'),
                'path' => 'media/ads/kinesiologia-deportiva-sur.png',
                'alt' => 'Kinesiología Deportiva Sur',
            ],
        ];

        $media = [];

        foreach ($files as $key => $file) {
            if (! is_file($file['source'])) {
                throw new \RuntimeException("No se encontró la imagen de seed: {$file['source']}");
            }

            Storage::disk('public')->put($file['path'], file_get_contents($file['source']));

            $dimensions = getimagesize($file['source']);

            $media[$key] = Media::query()->updateOrCreate(
                ['path' => $file['path']],
                [
                    'disk' => 'public',
                    'original_name' => basename($file['source']),
                    'mime' => $this->mimeType($file['source']),
                    'size' => filesize($file['source']),
                    'width' => $dimensions[0] ?? null,
                    'height' => $dimensions[1] ?? null,
                    'alt_text' => $file['alt'],
                ],
            );
        }

        return $media;
    }

    private function mimeType(string $path): string
    {
        $info = getimagesize($path);

        return $info['mime'] ?? 'application/octet-stream';
    }

    private function seedSocialLinks(): void
    {
        $links = [
            ['platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://www.facebook.com/', 'sort_order' => 1],
            ['platform' => 'whatsapp', 'label' => 'WhatsApp', 'url' => 'https://wa.me/5493704123456', 'sort_order' => 2],
            ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://www.instagram.com/', 'sort_order' => 3],
        ];

        foreach ($links as $link) {
            SocialLink::query()->updateOrCreate(
                ['platform' => $link['platform']],
                $link + ['is_active' => true],
            );
        }
    }

    private function seedActivities(): void
    {
        $activities = [
            [
                'title' => 'Escuelita y formativas',
                'description' => 'Iniciación y formación deportiva, con clases en gimnasios de la ciudad y seguimiento por categoría.',
                'type' => 'actividad',
                'home_order' => 1,
                'sort_order' => 1,
            ],
            [
                'title' => 'Campus de vóley',
                'description' => 'Entrenamientos, campus intensivos y clínicas para todos los niveles, a cargo del equipo del campus.',
                'type' => 'actividad',
                'home_order' => 2,
                'sort_order' => 2,
            ],
            [
                'title' => 'Capacitación para profes',
                'description' => 'El director del campus dicta charlas y capacitaciones a docentes de vóley, en el campus y en otras instituciones.',
                'type' => 'actividad',
                'home_order' => 3,
                'sort_order' => 3,
            ],
            [
                'title' => 'Clínica de vóley',
                'description' => 'Clase abierta para jóvenes de 12 a 16 años. Cupo limitado y coordinación por contacto.',
                'type' => 'curso',
                'home_order' => 4,
                'sort_order' => 4,
                'starts_at' => '2027-01-24 10:00:00',
                'schedule' => 'Sábado 10:00',
                'location' => 'Campus de Vóley',
                'capacity' => 20,
                'registration_open' => true,
            ],
        ];

        foreach ($activities as $activity) {
            Activity::query()->updateOrCreate(
                ['title' => $activity['title']],
                $activity + [
                    'is_active' => true,
                    'is_featured_home' => true,
                ],
            );
        }
    }

    private function seedEvents(): void
    {
        $events = [
            [
                'title' => 'Cena de fin de año',
                'description' => 'Encuentro del club y de la comunidad del campus en la sede central.',
                'starts_at' => '2026-12-27 21:00:00',
                'location' => 'Sede central',
                'sort_order' => 1,
            ],
            [
                'title' => 'Torneo de verano',
                'description' => 'Dos días de vóley en el campus con categorías formativas y primera división.',
                'starts_at' => '2027-01-17 09:00:00',
                'location' => 'Campus de Vóley',
                'sort_order' => 2,
            ],
            [
                'title' => 'Capacitación para profes',
                'description' => 'Charla del director sobre enseñanza y planificación en categorías formativas.',
                'starts_at' => '2027-01-22 19:00:00',
                'location' => 'Campus de Vóley',
                'sort_order' => 3,
            ],
            [
                'title' => 'Clínica de vóley',
                'description' => 'Clase abierta para chicas de 12 a 16 años. Cupo limitado.',
                'starts_at' => '2027-01-24 10:00:00',
                'location' => 'Campus de Vóley',
                'sort_order' => 4,
            ],
        ];

        foreach ($events as $event) {
            Event::query()->updateOrCreate(
                ['title' => $event['title']],
                $event + ['is_active' => true],
            );
        }
    }

    /**
     * @param  array<string, Media>  $media
     */
    private function seedAdvertisements(array $media): void
    {
        $ads = [
            [
                'title' => 'Panadería La Espiga',
                'media_id' => $media['ad_panaderia']->id,
                'link_url' => 'https://example.com/panaderia-la-espiga',
                'sort_order' => 1,
            ],
            [
                'title' => 'Ferretería Torres',
                'media_id' => $media['ad_ferreteria']->id,
                'link_url' => 'https://example.com/ferreteria-torres',
                'sort_order' => 2,
            ],
            [
                'title' => 'Kinesiología Deportiva Sur',
                'media_id' => $media['ad_kinesiologia']->id,
                'link_url' => 'https://example.com/kinesiologia-deportiva-sur',
                'sort_order' => 3,
            ],
        ];

        foreach ($ads as $ad) {
            Advertisement::query()->updateOrCreate(
                ['title' => $ad['title']],
                $ad + ['is_active' => true],
            );
        }
    }
}
