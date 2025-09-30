<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class Shop extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'owner_id',
        'settings',
        'subdomain',
        'expires_at',
        'domain',
        'address',
        'phone',
        'is_active',
    ];


    protected $casts = [
        'settings' => 'array',
        'expires_at' => 'datetime',
    ];


    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }


    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function backgroundColors(): HasMany
    {
        return $this->hasMany(BackgroundColor::class);
    }

    public function collectionPoints(): HasMany
    {
        return $this->hasMany(CollectionPoint::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function drivers(): HasMany
    {
        return $this->hasMany(Driver::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function marquee(): HasMany
    {
        return $this->hasMany(MarqueeMessage::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function navigationLogos(): HasMany
    {
        return $this->hasMany(NavigationLogoHeader::class);
    }

    public function headers(): HasMany
    {
        return $this->hasMany(Header::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class);
    }

    public function siteFooters(): HasMany
    {
        return $this->hasMany(SiteFooter::class);
    }


    // app/Models/Shop.php


    public function isExpiringSoon(int $days = 3): bool
    {
        return $this->expires_at !== null
            && $this->expires_at->isFuture()
            && $this->expires_at->diffInDays(now()) <= $days;
    }


    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }


    protected static function booted()
    {
        static::created(function ($shop) {
            $defaultCategories = ['Home & Fashion', 'Books', 'Sports', 'Electronics'];

            foreach ($defaultCategories as $name) {
                Category::updateOrCreate(
                    ['shop_id' => $shop->id, 'slug' => Str::slug($name)],
                    ['name' => $name]
                );
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
