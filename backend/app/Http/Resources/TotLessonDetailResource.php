<?php

namespace App\Http\Resources;

use App\Support\TotSection;
use App\Support\YouTubeUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TotLessonDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $grade = $this->grade;
        $lessons = $grade->lessons()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('lesson_number')
            ->get();
        $position = $lessons->search(fn ($lesson) => $lesson->getKey() === $this->getKey());
        $position = $position === false ? null : $position + 1;
        $previous = $position && $position > 1 ? $lessons[$position - 2] : null;
        $next = $position && $position < $lessons->count() ? $lessons[$position] : null;

        return [
            'id' => $this->id,
            'lesson_number' => $this->lesson_number,
            'title' => $this->title,
            'description' => $this->description,
            'media_type' => $this->media_type,
            'video_url' => $this->media_type === 'video_upload' ? $this->videoUrl() : null,
            'youtube_embed_url' => $this->media_type === 'youtube' && is_string($this->youtube_url)
                ? YouTubeUrl::normalize($this->youtube_url)
                : null,
            'duration_seconds' => $this->duration_seconds,
            'grade' => [
                'id' => $grade->id,
                'title' => $grade->title,
                'section' => $grade->section,
                'section_label' => TotSection::label($grade->section),
            ],
            'previous_lesson' => $previous ? ['id' => $previous->id, 'title' => $previous->title] : null,
            'next_lesson' => $next ? ['id' => $next->id, 'title' => $next->title] : null,
            'position' => $position,
            'total_lessons' => $lessons->count(),
        ];
    }
}
