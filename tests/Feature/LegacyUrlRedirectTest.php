<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LegacyUrlRedirectTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('legacyUrls')]
    public function test_legacy_url_redirects_to_the_current_route(string $legacyUrl, string $routeName): void
    {
        $this->get($legacyUrl)->assertRedirect(route($routeName));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function legacyUrls(): array
    {
        return [
            'index' => ['/index.html', 'home'],
            'prototipo' => ['/prototipo.html', 'home'],
            'diagnostico' => ['/diagnostico.html', 'home'],
            'club' => ['/club.html', 'club.index'],
            'actividades' => ['/actividades.html', 'activities.index'],
            'eventos' => ['/eventos.html', 'events.index'],
            'admin' => ['/admin.html', 'login'],
        ];
    }
}
