<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'status',
        'provider_name',
        'provider_id',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    /**
     * Get orders placed by this user.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get saved addresses of this user.
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    /**
     * Get user default shipping address.
     */
    public function defaultAddress()
    {
        return $this->hasOne(UserAddress::class)->where('is_default', true);
    }

    /**
     * Check if user has purchased a specific product.
     */
    public function hasPurchasedProduct(int|string $productId): bool
    {
        return OrderItem::whereHas('order', function ($query) {
            $query->where('user_id', $this->id)
                  ->whereIn('payment_status', ['paid', 'pending'])
                  ->whereIn('order_status', ['delivered', 'processing', 'shipped']);
        })->where('product_id', $productId)->exists();
    }
    /**
     * Get avatar image URL with fallback to null.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if (empty($this->avatar)) {
            return null;
        }

        if (\Illuminate\Support\Str::startsWith($this->avatar, ['http://', 'https://'])) {
            return $this->avatar;
        }

        if (\Illuminate\Support\Str::startsWith($this->avatar, 'storage/')) {
            return asset($this->avatar);
        }

        return asset('storage/' . $this->avatar);
    }

    /**
     * Check if the user has administrative privileges (Admin, Manager, Staff, etc.).
     */
    public function hasAdminAccess(): bool
    {
        try {
            if ($this->hasAnyRole(['Admin', 'Manager', 'Staff', 'admin', 'Super Admin'])) {
                return true;
            }
        } catch (\Throwable $e) {
            // Spatie roles not initialized or error
        }

        $roleAttr = strtolower(trim($this->role ?? ''));
        if (in_array($roleAttr, ['admin', 'manager', 'staff', 'superadmin', 'super_admin'])) {
            return true;
        }

        try {
            if ($this->can('dashboard.view')) {
                return true;
            }
        } catch (\Throwable $e) {
            // Permission check fallback
        }

        return false;
    }
}

