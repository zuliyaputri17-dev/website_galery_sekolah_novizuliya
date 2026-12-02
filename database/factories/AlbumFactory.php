<?php

namespace Database\Factories;

use App\Enums\GalleryCategory;
use App\Models\Album;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Album>
 */
class AlbumFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Album '.fake()->unique()->city(),
            'category' => fake()->randomElement(GalleryCategory::cases()),
            'description' => fake()->paragraph(),
        ];
    }

    public function category(GalleryCategory $category): static
    {
        return $this->state(fn (): array => ['category' => $category]);
    }
}
