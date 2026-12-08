<?php

namespace App\Http\Resources;

use App\Support\TotSection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class TotGradeDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $lessons = $this->lessons()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('lesson_number')
            ->get();

        return [
            'id' => $this->id,
            'collection' => $this->collection,
            'section' => $this->section,
            'section_label' => TotSection::label($this->section),
            'title' => $this->title,
            'description' => $this->description,
            'thumbnail_url' => $this->thumbnail_path ? Storage::disk('public')->url($this->thumbnail_path) : null,
            'lesson_count' => $lessons->count(),
            'sort_order' => $this->sort_order,
            'is_published' => $this->is_published,
            'lessons' => TotLessonResource::collection($lessons),
        ];
    }
}
