<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'description', 'file_url', 'type', 'status', 'thumbnail'])]
class Activity extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function media(): MorphMany
    {
        return $this->morphMany(ContentMedia::class, 'owner')->orderBy('sort_order')->orderBy('id');
    }

    public function thumbnailUrl(): ?string
    {
        if ($this->thumbnail && Storage::disk('public')->exists($this->thumbnail)) {
            return url(Storage::disk('public')->url($this->thumbnail));
        }

        return null;
    }

    public function mediaUrl(): ?string
    {
        if (! $this->file_url) {
            return null;
        }

        if ($this->type === 'video') {
            return $this->file_url;
        }

        if (Storage::disk('public')->exists($this->file_url)) {
            return url(Storage::disk('public')->url($this->file_url));
        }

        return null;
    }
}
