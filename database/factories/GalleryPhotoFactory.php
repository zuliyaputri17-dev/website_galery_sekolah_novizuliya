<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\GalleryPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryPhoto>
 */
class GalleryPhotoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'album_id' => Album::factory(),
            'image_path' => 'gallery/'.fake()->uuid().'.jpg',
            'caption' => fake()->sentence(4),
            'sort_order' => fake()->numberBetween(1, 12),
        ];
    }

    public function forAlbum(Album $album): static
    {
        return $this->state(fn (): array => ['album_id' => $album->id]);
    }
}
