<?php

namespace Database\Factories;

use App\Models\GalleryPhoto;
use App\Models\PhotoLike;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PhotoLike>
 */
class PhotoLikeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gallery_photo_id' => GalleryPhoto::factory(),
            'visitor_token' => Str::uuid()->toString(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }
}
