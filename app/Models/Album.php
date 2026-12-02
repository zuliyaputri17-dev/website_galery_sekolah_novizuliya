<?php

namespace App\Models;

use App\Enums\GalleryCategory;
use Database\Factories\AlbumFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'category', 'description'])]
class Album extends Model
{
    /** @use HasFactory<AlbumFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => GalleryCategory::class,
        ];
    }

    /**
     * @return HasMany<GalleryPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function coverPhoto(): ?GalleryPhoto
    {
        return $this->photos->first();
    }

    protected static function booted(): void
    {
        static::deleting(function (Album $album): void {
            $album->photos()->get()->each(fn (GalleryPhoto $photo) => $photo->delete());
        });
    }
}
