<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name_en', 'name_my', 'sort_order', 'is_active'])]
class SchoolClass extends Model
{
    protected function casts(): array
    {
        return ['sort_order' => 'integer', 'is_active' => 'boolean'];
    }

    public function songs(): HasMany
    {
        return $this->hasMany(SongTrack::class)->where('collection', 'grade');
    }
}
