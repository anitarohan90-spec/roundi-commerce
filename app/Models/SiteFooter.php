<?php

namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SiteFooter extends ShopModel implements HasMedia
{
     use HasFactory, BelongsToShop, InteractsWithMedia;
    protected $fillable = [
        'logo',
        'link',
        'footer_text',
        'bg_color',
        'shop_id',
    ];

    protected function getLogoUrlAttribute(): ?string
    {
        $media = $this->getFirstMedia('logos');
        
        if ($media) {
            return $media->getUrl();
        }

        // Fallback to legacy 'logo' column if it exists
        return $this->logo ? Storage::url('footers/' . $this->logo) : null;
    }


    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Media Library
    |--------------------------------------------------------------------------
    */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logos')
            ->singleFile();
    }
}
