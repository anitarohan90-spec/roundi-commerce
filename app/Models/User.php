<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasDefaultTenant;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Models\Shop;

class User extends Authenticatable implements HasTenants, HasDefaultTenant, FilamentUser, MustVerifyEmail, HasMedia
{
    use HasFactory, Notifiable, InteractsWithMedia;

    // --- Properties ---
    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN       = 'admin';
    const ROLE_SHOP_OWNER  = 'shop_owner';
    const ROLE_DRIVER      = 'driver';
    const ROLE_CUSTOMER    = 'customer';

    protected $fillable = [
        'name', 'email', 'password', 'profile_photo', 'role', 'phone', 'avatar',
        'shop_id', 'email_verified_at', 'license_number', 'vehicle_type',
        'vehicle_plate', 'is_online', 'is_available',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'role'              => 'string',
    ];

    // --- Relationships ---

    /**
     * A user who is a shop owner owns one shop.
     */
    public function ownedShop(): HasOne
    {
        return $this->hasOne(Shop::class, 'owner_id');
    }

    // --- Filament Tenancy & Panel Access ---

    /**
     * Determines if the user can access the given Filament panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // ✅ REFACTORED: Uses helper methods for better readability.
        return match ($panel->getId()) {
            'admin' => $this->isGlobalAdmin(),
            'shop'  => $this->isShopOwner() || $this->isGlobalAdmin(),
            default => false,
        };
    }

    /**
     * Determines if the user can access the given tenant (shop).
     */
    public function canAccessTenant(Model $tenant): bool
    {
        // ✅ REFACTORED: Uses the isGlobalAdmin() helper.
        if ($this->isGlobalAdmin()) {
            return true;
        }

        // Shop owners can only access the shop they own.
        return $this->ownedShop?->id === $tenant->id;
    }

    /**
     * Determines if the user can access Filament panels.
     */
    public function canAccessFilamentPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'admin' => $this->isGlobalAdmin(),
            'shop' => $this->isShopOwner() || $this->isGlobalAdmin(),
            default => false,
        };
    }

    /**
     * Returns the collection of tenants (shops) the user has access to.
     */
    public function getTenants(Panel $panel): Collection
    {
        if ($panel->getId() !== 'shop') {
            return collect();
        }

        return match (true) {
            $this->isGlobalAdmin() => Shop::all(),
            $this->isShopOwner() && $this->shops()->exists() => $this->shops,
            default => collect(),
        };
    }

    public function getDefaultTenant(Panel $panel): ?Model
    {
        if ($panel->getId() !== 'shop') {
            return null;
        }

        if ($this->isGlobalAdmin()) {
            return Shop::first();
        }

        return $this->ownedShop;
    }



    // --- Role Check Helpers ---

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * ✅ NEW: Helper to check for any administrative role.
     */
    public function isGlobalAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN]);
    }

    public function isShopOwner(): bool
    {
        return $this->role === self::ROLE_SHOP_OWNER;
    }

    // --- General Helpers & Accessors ---

    public function getAvatarUrlAttribute(): string
    {
        $media = $this->getFirstMedia('avatars');

        if ($media) {
            return $media->getUrl();
        }

        if ($this->avatar && file_exists(public_path('storage/' . $this->avatar))) {
            return asset('storage/' . $this->avatar);
        }

        if ($this->profile_photo && (Str::startsWith($this->profile_photo, 'http://') || Str::startsWith($this->profile_photo, 'https://'))) {
            return $this->profile_photo;
        }

        if ($this->profile_photo && file_exists(public_path('storage/' . $this->profile_photo))) {
            return asset('storage/' . $this->profile_photo);
        }

        return '';
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if ($this->profile_photo && (Str::startsWith($this->profile_photo, 'http://') || Str::startsWith($this->profile_photo, 'https://'))) {
            return $this->profile_photo;
        }

        if ($this->profile_photo && file_exists(public_path('storage/' . $this->profile_photo))) {
            return asset('storage/' . $this->profile_photo);
        }

        return null;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatars')->singleFile();
    }

    public function getRoleAttribute($value): string
    {
        return $value ?? self::ROLE_CUSTOMER;
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->name));
        $initials = '';

        foreach ($words as $w) {
            $initials .= strtoupper(mb_substr($w, 0, 1));
            if (mb_strlen($initials) >= 2) break;
        }

        return $initials ?: 'U';
    }

    public function avatarColor(): string
    {
        $colors = [
            'bg-indigo-600', 'bg-rose-600', 'bg-amber-600', 'bg-emerald-600',
            'bg-cyan-600', 'bg-fuchsia-600', 'bg-purple-600', 'bg-blue-600',
            'bg-teal-600', 'bg-orange-600',
        ];
        $index = crc32((string) $this->email ?: $this->name ?: 'user') % count($colors);
        return $colors[$index];
    }

     /**
     * The shops that the user owns.
     * This is REQUIRED for Filament's multi-tenancy.
     */
    /**
 * The shops that the user owns.
 * This is REQUIRED for Filament's multi-tenancy.
 */
public function shops(): HasMany
{
    return $this->hasMany(Shop::class, 'owner_id');
}

    /**
     * You might still have a 'shop' relationship for a single tenant.
     * It's good to keep, but 'shops' is what Filament will use.
     */
    public function shop():HasOne
    {
        return $this->hasOne(Shop::class, 'owner_id');
    }
}
