<?php

namespace App\Models;

use Database\Factories\GalleryPhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['album_id', 'image_path', 'caption', 'sort_order'])]
class GalleryPhoto extends Model
{
    /** @use HasFactory<GalleryPhotoFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Album, $this>
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    /**
     * @return HasMany<PhotoLike, $this>
     */
    public function likes(): HasMany
    {
        return $this->hasMany(PhotoLike::class);
    }

    /**
     * @return HasMany<PhotoComment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(PhotoComment::class);
    }

    public function imageUrl(): string
    {
        return Storage::disk('public')->url($this->image_path);
    }

    public function displayTitle(): string
    {
        return $this->caption ?: 'Foto '.$this->album->title;
    }

    protected static function booted(): void
    {
        static::deleting(function (GalleryPhoto $photo): void {
            Storage::disk('public')->delete($photo->image_path);
        });
    }
}
