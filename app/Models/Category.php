<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'status',
    ];

    /**
     * Get subcategories for this category.
     */
    public function subCategories(): HasMany
    {
        return $this->hasMany(SubCategory::class);
    }

    /**
     * Get products for this category.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
