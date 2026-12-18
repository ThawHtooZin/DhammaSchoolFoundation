<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['item_id', 'option_values', 'option_signature', 'price', 'stock_quantity', 'is_default', 'is_active'])]
class ItemVariant extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'option_values' => 'array',
            'price' => 'integer',
            'stock_quantity' => 'integer',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ItemImage::class, 'variant_id')->orderBy('sort_order')->orderBy('id');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'variant_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'variant_id');
    }
}
