<?php

namespace Tests\Feature\Services;

use App\Models\Media;
use App\Models\User;
use App\Services\MediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_image_is_reencoded_resized_and_registered(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('foto.jpg', 3000, 2000);

        $media = app(MediaService::class)->storeImage($file, 'hero', 'Foto del hero', $user->id, 1200);

        $this->assertInstanceOf(Media::class, $media);
        $this->assertSame('public', $media->disk);
        $this->assertSame('image/webp', $media->mime);
        $this->assertSame('image/webp', getimagesizefromstring(Storage::disk('public')->get($media->path))['mime']);
        $this->assertSame(1200, $media->width);
        $this->assertSame(800, $media->height);
        $this->assertSame('Foto del hero', $media->alt_text);
        $this->assertSame($user->id, $media->uploaded_by);
        $this->assertTrue(Storage::disk('public')->exists($media->path));
        $this->assertStringEndsWith('.webp', $media->path);
    }

    public function test_pdf_is_stored_with_a_random_name(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('cv-reynaldo.pdf', 10, 'application/pdf');

        $media = app(MediaService::class)->storePdf($file, 'contact', $user->id);

        $this->assertSame('application/pdf', $media->mime);
        $this->assertStringEndsWith('.pdf', $media->path);
        $this->assertStringNotContainsString('cv-reynaldo', $media->path);
        $this->assertTrue(Storage::disk('public')->exists($media->path));
        $this->assertNull($media->width);
        $this->assertNull($media->height);
    }
}
