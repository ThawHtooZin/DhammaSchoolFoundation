<?php

namespace App\Http\Resources;

use App\Support\TotSection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class TotGradeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'collection' => $this->collection,
            'section' => $this->section,
            'section_label' => TotSection::label($this->section),
            'title' => $this->title,
            'description' => $this->description,
            'thumbnail_url' => $this->thumbnail_path ? Storage::disk('public')->url($this->thumbnail_path) : null,
            'lesson_count' => $this->lessons()->where('is_published', true)->count(),
            'sort_order' => $this->sort_order,
            'is_published' => $this->is_published,
        ];
    }
}
