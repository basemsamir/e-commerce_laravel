<?php

namespace App;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /**
     * Format the discount price with two decimals.
     */
    protected function discountPrice(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => number_format($value, 2),
        );
    }

    /**
     * Format the original price with two decimals.
     */
    protected function originalPrice(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => number_format($value, 2),
        );
    }

    /**
     * Search based on title.
     */
    public function scopeSearch_Title($query, $title)
    {
        return $query->where('title', 'like', "%$title%");
    }

    /* Category relationship */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function hot_products(): HasMany
    {
        return $this->hasMany(HotProduct::class);
    }
}
