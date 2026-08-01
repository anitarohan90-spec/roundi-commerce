<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Shop extends Model implements HasMedia
{
    use HasFactory, HasSlug, InteractsWithMedia;

    protected $fillable = [
        'name',
        'slug',
        'owner_id',
        'settings',
        'subdomain',
        'domain',
        'address',
        'phone',
        'logo', // Retained for legacy data fallback
        'is_active',
        'expires_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'expires_at' => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function getTenantKeyName(): string
    {
        return 'slug'; // used in ->tenant(Shop::class, 'slug') in panel provider
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function header()
    {
        return $this->hasOne(Header::class);
    }

    public function backgroundColor()
    {
        return $this->hasOne(BackgroundColor::class);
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

    /**
     * Required by HasTenancy interface: returns menu items for tenant switcher.
     */
    public function getTenantMenuItemsList(): Collection 
    {
        return collect([
            // Add any tenant-specific menu items here if needed
        ]);
    }

    public function getTenantName(): string
    {
        return $this->name;
    }

    /**
     * Required by HasTenancy interface: returns menu items for tenant switcher.
     */
    public function getTenantMenuItems(): Collection
    {
        return collect([
            // Add any tenant-specific menu items here if needed
        ]);
    }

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
        parent::booted();

        static::creating(function ($shop) {
            if (empty($shop->slug)) {
                $shop->slug = Str::slug($shop->name);
            }
        });
        
        // ShopObserver handles category/product creation to prevent conflicts
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * 🌐 Helper to get the public storefront URL of the shop.
     */
    public function publicUrl(): string
    {
        return route('tenant.shop.show', ['tenant' => $this->slug]);
    }

    public function getLogoUrlAttribute(): ?string
    {
        $media = $this->getFirstMedia('logos');
        
        if ($media) {
            return $media->getUrl();
        }

        // Fallback to legacy 'logo' column if it exists
        return $this->logo ? Storage::url('logos/' . $this->logo) : null;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logos')
            ->singleFile();
    }
}