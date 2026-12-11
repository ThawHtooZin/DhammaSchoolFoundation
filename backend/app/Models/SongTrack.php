<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['collection', 'grade_id', 'title_en', 'description_en', 'audio_path', 'audio_mime_type', 'audio_size', 'youtube_url', 'sort_order', 'is_published'])]
class SongTrack extends Model
{
    protected static function booted(): void
    {
        static::saving(function (SongTrack $songTrack): void {
            if ($songTrack->collection === 'grade') {
                $songTrack->description_en = null;
                $songTrack->sort_order = 0;
                $songTrack->is_published = true;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'grade_id' => 'integer',
            'audio_size' => 'integer',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }
}
