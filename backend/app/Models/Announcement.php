<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'content', 'thumbnail', 'status', 'publish_at', 'created_by'])]
class Announcement extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'publish_at' => 'datetime',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(ManagementAccount::class, 'created_by');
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

    public function imageUrl(): ?string
    {
        return $this->thumbnailUrl();
    }
}
