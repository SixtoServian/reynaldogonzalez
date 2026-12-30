<?php

namespace Tests\Feature;

use App\Models\HeroSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminHeroSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_replace_hero_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->put(route('admin.hero.update'), [
            'campus_hero_logo' => UploadedFile::fake()->image('logo.jpg', 800, 800),
            'campus_hero_background' => UploadedFile::fake()->image('fondo.jpg', 2400, 1600),
            'cis_hero_shield' => UploadedFile::fake()->image('escudo.png', 600, 600),
        ]);

        $response->assertRedirect(route('admin.hero.edit'));

        $hero = HeroSetting::query()->firstOrFail();

        $this->assertNotNull($hero->campus_hero_logo_media_id);
        $this->assertNotNull($hero->campus_hero_background_media_id);
        $this->assertNotNull($hero->cis_hero_shield_media_id);
        $this->assertSame('image/webp', $hero->campusLogo->mime);
        $this->assertTrue(Storage::disk('public')->exists($hero->campusLogo->path));
        $this->assertSame($admin->id, $hero->updated_by);
    }
}
