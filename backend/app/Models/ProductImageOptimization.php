<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['source_path', 'status', 'recipe_version', 'source_hash', 'variants', 'error'])]
class ProductImageOptimization extends Model
{
    protected function casts(): array
    {
        return [
            'recipe_version' => 'integer',
            'variants' => 'array',
        ];
    }
}
