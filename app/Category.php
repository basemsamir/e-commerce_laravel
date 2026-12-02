<?php

namespace App;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'main_category_id',
        'status',
    ];

    /**
     * Capitalize the first letter of the category name.
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => ucfirst($value),
        );
    }

    public function parentcategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'main_category_id');
    }

    public function subcategories(): HasMany
    {
        return $this->hasMany(Category::class, 'main_category_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
