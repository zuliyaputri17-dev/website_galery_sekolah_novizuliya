<?php

namespace Database\Factories;

use App\Models\GalleryPhoto;
use App\Models\PhotoComment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PhotoComment>
 */
class PhotoCommentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gallery_photo_id' => GalleryPhoto::factory(),
            'name' => fake()->name(),
            'body' => fake()->sentence(12),
            'visitor_token' => Str::uuid()->toString(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }
}
