<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'position', 'photo_path', 'type', 'sort_order'])]
class TotProfile extends Model
{
    use HasFactory;

    public const TYPES = ['technician', 'instructor'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }
}
