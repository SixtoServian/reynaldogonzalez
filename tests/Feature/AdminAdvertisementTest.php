<?php

namespace Tests\Feature;

use App\Models\Advertisement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAdvertisementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_an_advertisement_with_an_optimized_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.advertisements.store'), [
            'title' => 'Panadería La Espiga',
            'link_url' => 'https://example.com/panaderia',
            'image' => UploadedFile::fake()->image('banner.jpg', 800, 800),
            'is_active' => '1',
            'sort_order' => 1,
        ]);

        $response->assertRedirect(route('admin.advertisements.index'));

        $advertisement = Advertisement::query()->firstOrFail();

        $this->assertSame('Panadería La Espiga', $advertisement->title);
        $this->assertSame('image/webp', $advertisement->media->mime);
        $this->assertTrue(Storage::disk('public')->exists($advertisement->media->path));
        $this->assertSame($admin->id, $advertisement->created_by);
    }

    public function test_advertisement_requires_an_image_on_creation(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.advertisements.store'), [
            'title' => 'Sin imagen',
            'link_url' => 'https://example.com/',
            'is_active' => '1',
            'sort_order' => 1,
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('advertisements', 0);
    }

    public function test_admin_can_toggle_advertisement_status(): void
    {
        $admin = User::factory()->create();
        $advertisement = Advertisement::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.advertisements.toggle', $advertisement))
            ->assertRedirect();

        $this->assertFalse($advertisement->fresh()->is_active);
    }
}
