<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    protected $model = Media::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'disk' => 'public',
            'path' => 'media/'.fake()->uuid().'.jpg',
            'original_name' => 'imagen.jpg',
            'mime' => 'image/jpeg',
            'size' => 1024,
            'width' => 1200,
            'height' => 800,
            'alt_text' => fake()->sentence(3),
            'uploaded_by' => null,
        ];
    }
}
