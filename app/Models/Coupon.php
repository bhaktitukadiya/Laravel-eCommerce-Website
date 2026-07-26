<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'min_purchase',
        'max_discount',
        'start_date',
        'end_date',
        'total_use_limit',
        'used_count',
        'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'status' => 'boolean',
    ];

    /**
     * Check if coupon is currently valid.
     */
    public function isValid(?float $cartTotal = 0): bool
    {
        if (!$this->status) {
            return false;
        }

        if ($this->start_date && now()->lt($this->start_date)) {
            return false;
        }

        if ($this->end_date && now()->gt($this->end_date)) {
            return false;
        }

        if ($this->total_use_limit !== null && $this->used_count >= $this->total_use_limit) {
            return false;
        }

        if ($cartTotal > 0 && $this->min_purchase > 0 && $cartTotal < $this->min_purchase) {
            return false;
        }

        return true;
    }

    /**
     * Calculate discount amount for a given cart total.
     */
    public function calculateDiscount(float $cartTotal): float
    {
        if (!$this->isValid($cartTotal)) {
            return 0.00;
        }

        if ($this->discount_type === 'percent') {
            $discount = ($cartTotal * $this->discount_value) / 100;
            if ($this->max_discount !== null && $discount > $this->max_discount) {
                return (float)$this->max_discount;
            }
            return (float)$discount;
        }

        return min((float)$this->discount_value, $cartTotal);
    }
}
