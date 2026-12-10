<?php

namespace App\Http\Resources\Media;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SchoolClassResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => ['en' => $this->name_en, 'my' => $this->name_my],
            'sort_order' => $this->sort_order,
            'song_count' => $this->songs_count ?? $this->songs()->where('is_published', true)->count(),
        ];
    }
}
