<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClubPostsTest extends TestCase
{
    use RefreshDatabase;

    public function test_actualidad_page_lists_active_posts_and_paginates_by_twelve(): void
    {
        Post::factory()->count(13)->create([
            'published_at' => now()->subDay(),
        ]);
        $inactive = Post::factory()->inactive()->create([
            'title' => 'Publicación oculta',
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get(route('club.posts.index'));

        $response->assertOk();
        $response->assertSee('Actualidad del club');
        $response->assertSee('Siguiente →');
        $response->assertDontSee($inactive->title);
        $response->assertDontSee('<form', false);
        $response->assertSee(route('club.index'), false);
        $response->assertViewHas('posts', function ($posts): bool {
            return $posts->perPage() === 12
                && $posts->total() === 13
                && $posts->count() === 12;
        });

        $secondPage = $this->get(route('club.posts.index', ['page' => 2]));

        $secondPage->assertOk();
        $secondPage->assertViewHas('posts', function ($posts): bool {
            return $posts->total() === 13 && $posts->count() === 1;
        });
    }

    public function test_actualidad_page_shows_the_cis_menu_and_no_filters(): void
    {
        $response = $this->get(route('club.posts.index'));

        $response->assertOk();
        $response->assertSee('Secciones del Club Independencia Star', false);
        $response->assertSee('href="'.route('club.posts.index').'"', false);
    }
}
