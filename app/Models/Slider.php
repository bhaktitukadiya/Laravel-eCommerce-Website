<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    protected $fillable = [
        'badge',
        'title',
        'subtitle',
        'description',
        'image',
        'mobile_image',
        'btn_text',
        'btn_link',
        'btn_text_2',
        'btn_link_2',
        'text_color',
        'text_position',
        'serial_number',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'serial_number' => 'integer',
    ];

    /**
     * Scope to filter active sliders.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope to order sliders by serial number ascending.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('serial_number', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Get desktop banner image URL with fallback.
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return 'https://images.unsplash.com/photo-1556906781-9a412961c28c?auto=format&fit=crop&w=1920&q=80';
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return asset('storage/' . ltrim($this->image, '/'));
    }

    /**
     * Get mobile banner image URL with fallback.
     */
    public function getMobileImageUrlAttribute(): ?string
    {
        if (empty($this->mobile_image)) {
            return null;
        }

        if (str_starts_with($this->mobile_image, 'http://') || str_starts_with($this->mobile_image, 'https://')) {
            return $this->mobile_image;
        }

        return asset('storage/' . ltrim($this->mobile_image, '/'));
    }

    /**
     * Get properly resolved primary button URL with subdirectory/domain support.
     */
    public function getPrimaryButtonUrlAttribute(): string
    {
        return $this->resolveUrl($this->btn_link, route('shop.index'));
    }

    /**
     * Get properly resolved secondary button URL with subdirectory/domain support.
     */
    public function getSecondaryButtonUrlAttribute(): string
    {
        return $this->resolveUrl($this->btn_link_2, route('shop.index', ['on_sale' => 1]));
    }

    /**
     * Helper to resolve links safely (supporting /shop, external URLs, and fallback).
     */
    public function resolveUrl(?string $link, string $fallback): string
    {
        if (empty($link)) {
            return $fallback;
        }

        $link = trim($link);

        if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://')) {
            return $link;
        }

        if (str_starts_with($link, '#')) {
            return $link;
        }

        return url($link);
    }
}
