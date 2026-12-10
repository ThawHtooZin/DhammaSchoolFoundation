<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['collection', 'school_class_id', 'title_en', 'title_my', 'description_en', 'description_my', 'audio_path', 'audio_mime_type', 'audio_size', 'sort_order', 'is_published'])]
class SongTrack extends Model
{
    protected function casts(): array
    {
        return [
            'school_class_id' => 'integer',
            'audio_size' => 'integer',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }
}
