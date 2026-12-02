<?php

namespace App\Models;

use Database\Factories\PhotoCommentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['gallery_photo_id', 'name', 'body', 'visitor_token', 'ip_address', 'user_agent'])]
class PhotoComment extends Model
{
    /** @use HasFactory<PhotoCommentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<GalleryPhoto, $this>
     */
    public function photo(): BelongsTo
    {
        return $this->belongsTo(GalleryPhoto::class, 'gallery_photo_id');
    }
}
