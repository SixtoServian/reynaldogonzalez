<?php

namespace Tests\Feature;

use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSocialLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_social_link(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.social-links.store'), [
            'platform' => 'instagram',
            'label' => 'Instagram del campus',
            'url' => 'https://instagram.com/campus',
            'sort_order' => 1,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.social-links.index'));
        $this->assertDatabaseHas('social_links', [
            'platform' => 'instagram',
            'label' => 'Instagram del campus',
            'url' => 'https://instagram.com/campus',
            'is_active' => 1,
        ]);
    }

    public function test_admin_can_toggle_a_social_link(): void
    {
        $admin = User::factory()->create();
        $socialLink = SocialLink::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.social-links.toggle', $socialLink))
            ->assertRedirect();

        $this->assertFalse($socialLink->fresh()->is_active);
    }
}
