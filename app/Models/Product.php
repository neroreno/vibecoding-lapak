<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'slug', 'code', 'name', 'price', 'discount_price', 'category_id',
    'rating', 'review_count', 'estimated_time', 'description', 'image',
])]
class Product extends Model
{
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function addons(): HasMany
    {
        return $this->hasMany(ProductAddon::class);
    }

    public function dietLabels(): HasMany
    {
        return $this->hasMany(ProductDietLabel::class);
    }

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'discount_price' => 'integer',
            'rating' => 'float',
            'review_count' => 'integer',
            'estimated_time' => 'integer',
        ];
    }
}
