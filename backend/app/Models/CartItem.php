<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

#[Fillable(['cart_id', 'variant_id', 'quantity'])]
class CartItem extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['variant_id' => 'integer', 'quantity' => 'integer'];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function item(): HasOneThrough
    {
        return $this->hasOneThrough(Item::class, ItemVariant::class, 'id', 'id', 'variant_id', 'item_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ItemVariant::class, 'variant_id');
    }
}
