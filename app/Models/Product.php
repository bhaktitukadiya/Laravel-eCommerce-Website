<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'sub_category_id',
        'brand_id',
        'name',
        'slug',
        'description',
        'price',
        'sale_price',
        'discount_type',
        'discount_value',
        'discount_start_date',
        'discount_end_date',
        'video_link',
        'sku',
        'quantity',
        'image',
        'status',
    ];

    protected $casts = [
        'discount_start_date' => 'datetime',
        'discount_end_date' => 'datetime',
        'status' => 'boolean',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Retrieve the model for a bound value (supports both slug and numeric ID).
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where($field ?? 'slug', $value)
                    ->orWhere('id', $value)
                    ->first() ?? abort(404);
    }

    /**
     * Get product gallery images.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Get absolute URL for primary image.
     */
    public function getPrimaryImageUrlAttribute(): string
    {
        if ($this->image) {
            if (\Illuminate\Support\Str::startsWith($this->image, ['http://', 'https://'])) {
                return $this->image;
            }
            return asset('storage/' . $this->image);
        }
        return asset('admin/img/placeholder.png');
    }

    /**
     * Get category of the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get sub category of the product.
     */
    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    /**
     * Get brand of the product.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get product reviews.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Check if a specific user has purchased this product.
     */
    public function isPurchasedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $user->hasPurchasedProduct($this->id);
    }

    /**
     * Check if product is in current authenticated user's wishlist.
     */
    public function getIsWishlistedAttribute(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        static $userWishlistIds = null;
        if ($userWishlistIds === null) {
            $userWishlistIds = \App\Models\Wishlist::where('user_id', auth()->id())->pluck('product_id')->flip()->toArray();
        }

        return isset($userWishlistIds[$this->id]);
    }

    /**
     * Calculate current effective discounted price.
     */
    public function getDiscountedPriceAttribute(): float
    {
        $basePrice = (float)($this->sale_price ?: $this->price);

        if (!$this->discount_type || !$this->discount_value) {
            return $basePrice;
        }

        $now = now();
        if ($this->discount_start_date && $now->lt($this->discount_start_date)) {
            return $basePrice;
        }

        if ($this->discount_end_date && $now->gt($this->discount_end_date)) {
            return $basePrice;
        }

        if ($this->discount_type === 'percent') {
            $discount = ($basePrice * $this->discount_value) / 100;
            return max(0, round($basePrice - $discount, 2));
        }

        if ($this->discount_type === 'fixed') {
            return max(0, round($basePrice - $this->discount_value, 2));
        }

        return $basePrice;
    }

    /**
     * Get the discount percentage for display purposes.
     */
    public function getDiscountPercentageAttribute(): ?int
    {
        $original = (float)$this->price;
        $discounted = $this->discounted_price;

        if ($original <= 0 || $discounted >= $original) {
            return null;
        }

        return (int)round((($original - $discounted) / $original) * 100);
    }
}
