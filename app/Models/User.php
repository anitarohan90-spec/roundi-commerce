<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Lab404\Impersonate\Models\Impersonate;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    use HasFactory, Notifiable, Impersonate;

    // User roles
    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN       = 'admin';
    const ROLE_SHOP_OWNER  = 'shop_owner';
    const ROLE_DRIVER      = 'driver';
    const ROLE_CUSTOMER    = 'customer';

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo',
        'role',
        'phone',
        'avatar',
        'shop_id',            // ✅ Ensure shop_id is fillable for tenant-based users
        'email_verified_at',
        'license_number',
        'vehicle_type',
        'vehicle_plate',
        'is_online',
        'is_available',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'role'              => 'string',
    ];

    /** Accessor for avatar URL */
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar && file_exists(public_path('storage/' . $this->avatar))
            ? asset('storage/' . $this->avatar)
            : '';
    }

    /** Default role accessor */
    public function getRoleAttribute($value)
    {
        return $value ?? self::ROLE_CUSTOMER;
    }

    // ------------------------
    // Relationships
    // ------------------------

    /** User belongs to a single shop (tenant) */
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    /** Shop owners may own one shop */
    public function ownedShop(): HasOne
    {
        return $this->hasOne(Shop::class, 'owner_id');
    }

    // ------------------------
    // Helpers
    // ------------------------

    /** Initials helper (Blade: {{ auth()->user()->initials() }}) */
    public function initials(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->name));
        $initials = '';

        foreach ($words as $w) {
            $initials .= strtoupper(mb_substr($w, 0, 1));
            if (mb_strlen($initials) >= 2) break; // keep max 2 chars
        }

        return $initials ?: 'U';
    }

    /** Color class for initials circle */
    public function avatarColor(): string
    {
        $colors = [
            'bg-indigo-600','bg-rose-600','bg-amber-600','bg-emerald-600',
            'bg-cyan-600','bg-fuchsia-600','bg-purple-600','bg-blue-600',
            'bg-teal-600','bg-orange-600',
        ];
        $index = crc32((string) $this->email ?: $this->name ?: 'user') % count($colors);
        return $colors[$index];
    }

    

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return in_array($this->role, ['super_admin', 'admin']);
        }

        if ($panel->getId() === 'shop') {
            return $this->role === 'shop_owner'
                || in_array($this->role, ['super_admin', 'admin']);
        }

        return false;
    }

    // ------------------------
    // Role checks
    // ------------------------

    public function isSuperAdmin(): bool { return $this->role === self::ROLE_SUPER_ADMIN; }
    public function isAdmin(): bool      { return $this->role === self::ROLE_ADMIN; }
    public function isShopOwner(): bool  { return $this->role === self::ROLE_SHOP_OWNER; }
}


