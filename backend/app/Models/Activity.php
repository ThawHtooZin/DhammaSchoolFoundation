<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'description', 'file_url', 'type', 'status'])]
class Activity extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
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
