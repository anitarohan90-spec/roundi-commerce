<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends ShopModel implements HasMedia
{
    use HasFactory, HasSlug, InteractsWithMedia;

    protected $fillable = [
        'category_id',
        'shop_id',
        'name',
        'description',
        'image', // Retained for legacy data fallback
        'unit_price',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'unit_price' => 'decimal:2',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_items', 'product_id', 'order_id')
            ->withPivot('quantity');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getPriceAttribute(): string
    {
        return $this->unit_price;
    }

    /**
     * Cleaned up accessor prioritizing Media Library images safely.
     */
    public function getImageUrlAttribute(): ?string
    {
        $media = $this->relationLoaded('media') 
            ? $this->media->firstWhere('collection_name', 'images') 
            : $this->getFirstMedia('images');
        
        if ($media) {
            return $media->getUrl();
        }

        if (!$this->image) {
            return asset('images/default-product.png');
        }

        $imagePath = $this->image;
        if (!str_starts_with($imagePath, 'products/')) {
            $imagePath = 'products/' . $imagePath;
        }
        
        return Storage::disk('public')->url($imagePath);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->singleFile();
    }
}

