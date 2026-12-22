<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['group_id', 'name', 'photo_path', 'sort_order'])]
class OrganizationChartMember extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['group_id' => 'integer', 'sort_order' => 'integer'];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(OrganizationChartGroup::class, 'group_id');
    }
}
