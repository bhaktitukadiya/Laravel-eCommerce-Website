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
        'banner_image',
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
     * Get category thumbnail / icon URL with category-specific fallback.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            return asset('storage/' . ltrim($this->image, '/'));
        }

        $name = strtolower($this->name ?? '');

        if (str_contains($name, 'home') || str_contains($name, 'kitchen') || str_contains($name, 'appliance')) {
            return 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'electronic') || str_contains($name, 'gadget') || str_contains($name, 'phone') || str_contains($name, 'computer')) {
            return 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'women') || str_contains($name, 'dress')) {
            return 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'men')) {
            return 'https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'fashion') || str_contains($name, 'apparel') || str_contains($name, 'cloth')) {
            return 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'shoe') || str_contains($name, 'footwear') || str_contains($name, 'sneaker')) {
            return 'https://images.unsplash.com/photo-1556906781-9a412961c28c?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'sport') || str_contains($name, 'fitness') || str_contains($name, 'gym') || str_contains($name, 'outdoor')) {
            return 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'beauty') || str_contains($name, 'care') || str_contains($name, 'cosmetic') || str_contains($name, 'skincare')) {
            return 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'jewel') || str_contains($name, 'accessori') || str_contains($name, 'watch') || str_contains($name, 'bag')) {
            return 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'book') || str_contains($name, 'station') || str_contains($name, 'office')) {
            return 'https://images.unsplash.com/photo-1507842229450-496667140e69?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'toy') || str_contains($name, 'game') || str_contains($name, 'puzzle')) {
            return 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'auto') || str_contains($name, 'car') || str_contains($name, 'tool')) {
            return 'https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'health') || str_contains($name, 'well') || str_contains($name, 'vitamin')) {
            return 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=600&q=80';
        }

        return 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=600&q=80';
    }

    /**
     * Get category wide hero banner URL with category-specific fallback.
     */
    public function getBannerImageUrlAttribute(): ?string
    {
        if (!empty($this->banner_image)) {
            if (str_starts_with($this->banner_image, 'http://') || str_starts_with($this->banner_image, 'https://')) {
                return $this->banner_image;
            }
            return asset('storage/' . ltrim($this->banner_image, '/'));
        }

        $name = strtolower($this->name ?? '');

        // 1. Home & Kitchen
        if (str_contains($name, 'home') || str_contains($name, 'kitchen') || str_contains($name, 'appliance') || ($this->id ?? 0) == 3) {
            return asset('storage/sliders/home_kitchen_appliances.png');
        }

        // 2. Electronics & Computers
        if (str_contains($name, 'electronic') || str_contains($name, 'gadget') || str_contains($name, 'phone') || str_contains($name, 'computer')) {
            return 'https://images.unsplash.com/photo-1550009158-9ebf69173e03?auto=format&fit=crop&w=1920&q=80';
        }

        // 3. Men's Fashion
        if (str_contains($name, 'men') && !str_contains($name, 'women')) {
            return 'https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?auto=format&fit=crop&w=1920&q=80';
        }

        // 4. Women's Fashion
        if (str_contains($name, 'women') || str_contains($name, 'dress')) {
            return 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1920&q=80';
        }

        // 5. Fashion & Apparel (General)
        if (str_contains($name, 'fashion') || str_contains($name, 'apparel') || str_contains($name, 'cloth')) {
            return 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1920&q=80';
        }

        // 6. Footwear / Shoes
        if (str_contains($name, 'footwear') || str_contains($name, 'shoe') || str_contains($name, 'sneaker')) {
            return 'https://images.unsplash.com/photo-1556906781-9a412961c28c?auto=format&fit=crop&w=1920&q=80';
        }

        // 7. Sports & Fitness
        if (str_contains($name, 'sport') || str_contains($name, 'fitness') || str_contains($name, 'gym') || str_contains($name, 'outdoor')) {
            return 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1920&q=80';
        }

        // 8. Beauty & Personal Care
        if (str_contains($name, 'beauty') || str_contains($name, 'care') || str_contains($name, 'cosmetic') || str_contains($name, 'skincare')) {
            return 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=1920&q=80';
        }

        // 9. Jewelry & Accessories / Watches
        if (str_contains($name, 'jewel') || str_contains($name, 'accessori') || str_contains($name, 'watch') || str_contains($name, 'bag')) {
            return 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1920&q=80';
        }

        // 10. Books & Stationery
        if (str_contains($name, 'book') || str_contains($name, 'station') || str_contains($name, 'office')) {
            return 'https://images.unsplash.com/photo-1507842229450-496667140e69?auto=format&fit=crop&w=1920&q=80';
        }

        // 11. Toys & Games
        if (str_contains($name, 'toy') || str_contains($name, 'game') || str_contains($name, 'puzzle')) {
            return 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1920&q=80';
        }

        // 12. Automotive & Tools
        if (str_contains($name, 'auto') || str_contains($name, 'car') || str_contains($name, 'tool')) {
            return 'https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&w=1920&q=80';
        }

        // 13. Health & Wellness
        if (str_contains($name, 'health') || str_contains($name, 'well') || str_contains($name, 'vitamin')) {
            return 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1920&q=80';
        }

        return 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1920&q=80';
    }

    /**
     * Get products for this category.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
