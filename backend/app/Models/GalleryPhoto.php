<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['gallery_album_id', 'storage_path', 'mime_type', 'file_size', 'caption_en', 'caption_my', 'sort_order'])]
class GalleryPhoto extends Model
{
    protected function casts(): array
    {
        return ['gallery_album_id' => 'integer', 'file_size' => 'integer', 'sort_order' => 'integer'];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'gallery_album_id');
    }
}
