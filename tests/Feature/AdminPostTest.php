<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_post(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Pretemporada 2027',
            'body' => 'Ya empezó la preparación.',
            'provider' => 'instagram',
            'external_url' => 'https://instagram.com/p/ejemplo',
            'published_at' => '2026-12-20 10:00:00',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', [
            'title' => 'Pretemporada 2027',
            'provider' => 'instagram',
            'external_url' => 'https://instagram.com/p/ejemplo',
            'is_active' => 1,
            'created_by' => $admin->id,
        ]);
    }

    public function test_admin_can_edit_a_post(): void
    {
        $admin = User::factory()->create();
        $post = Post::factory()->create(['title' => 'Original', 'provider' => 'facebook']);

        $response = $this->actingAs($admin)->put(route('admin.posts.update', $post), [
            'title' => 'Actualizado',
            'provider' => 'youtube',
            'external_url' => 'https://youtube.com/watch?v=ejemplo',
            'published_at' => '2026-12-21 12:00:00',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Actualizado',
            'provider' => 'youtube',
            'updated_by' => $admin->id,
        ]);
    }

    public function test_admin_can_unpublish_and_publish_a_post(): void
    {
        $admin = User::factory()->create();
        $post = Post::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.posts.toggle', $post))
            ->assertRedirect();

        $this->assertFalse($post->fresh()->is_active);

        $this->actingAs($admin)
            ->patch(route('admin.posts.toggle', $post))
            ->assertRedirect();

        $this->assertTrue($post->fresh()->is_active);
    }
}
