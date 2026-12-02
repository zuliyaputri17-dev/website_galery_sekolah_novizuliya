<?php

namespace App\Models;

use Database\Factories\PhotoLikeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['gallery_photo_id', 'visitor_token', 'ip_address', 'user_agent'])]
class PhotoLike extends Model
{
    /** @use HasFactory<PhotoLikeFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<GalleryPhoto, $this>
     */
    public function photo(): BelongsTo
    {
        return $this->belongsTo(GalleryPhoto::class, 'gallery_photo_id');
    }
}
