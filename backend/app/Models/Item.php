<?php

namespace App\Models;

use App\Services\ProductImageOptimizationService;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'category_id', 'options', 'is_active'])]
class Item extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ItemVariant::class);
    }

    public function categoryRecord(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function getCategoryAttribute(): string
    {
        return $this->categoryRecord?->name ?? 'Uncategorized';
    }

    public function getCategoryNameMmAttribute(): ?string
    {
        return $this->categoryRecord?->name_mm;
    }

    public function defaultVariant(): HasOne
    {
        return $this->hasOne(ItemVariant::class)->where('is_default', true);
    }

    public function getPriceAttribute(): int
    {
        return (int) ($this->defaultVariant?->price ?? 0);
    }

    public function getStockQuantityAttribute(): int
    {
        return (int) ($this->defaultVariant?->stock_quantity ?? 0);
    }

    public function getImageAttribute(): ?string
    {
        if ($this->defaultVariant?->relationLoaded('images')) {
            return $this->defaultVariant->images->first()?->image_path;
        }

        return $this->defaultVariant?->images()->orderBy('id')->value('image_path');
    }

    public function getDescriptionAttribute(): ?string
    {
        return null;
    }

    public function availableStock(): int
    {
        return max(0, (int) $this->stock_quantity);
    }

    public function imageUrl(): string
    {
        $image = $this->image;
        if ($image && Storage::disk('public')->exists($image)) {
            return app(ProductImageOptimizationService::class)->urlFor($image, 'display');
        }

        return asset('images/item-placeholder.svg');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems(): HasManyThrough
    {
        return $this->hasManyThrough(CartItem::class, ItemVariant::class, 'item_id', 'variant_id');
    }
}
