<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'tot_grade_id', 'lesson_number', 'title', 'description', 'media_type',
    'video_path', 'youtube_url', 'duration_seconds', 'sort_order', 'is_published',
])]
class TotLesson extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'tot_grade_id' => 'integer',
            'lesson_number' => 'integer',
            'duration_seconds' => 'integer',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(TotGrade::class, 'tot_grade_id');
    }

    public function videoUrl(): ?string
    {
        if ($this->media_type !== 'video_upload' || ! is_string($this->video_path) || $this->video_path === '') {
            return null;
        }

        if (! Storage::disk('public')->exists($this->video_path)) {
            return null;
        }

        return url(Storage::disk('public')->url($this->video_path));
    }
}
