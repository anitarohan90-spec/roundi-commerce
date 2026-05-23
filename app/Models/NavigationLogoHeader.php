<?php

namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class NavigationLogoHeader extends ShopModel implements HasMedia
{
     use HasFactory, BelongsToShop, InteractsWithMedia;

     protected $fillable = [
        'logo', // Retained for fallback
        'link',
        'shop_id',
    ];

    protected function getLogoUrlAttribute(): ?string
    {
        $media = $this->getFirstMedia('logos');
        
        if ($media) {
            return $media->getUrl();
        }

        if (empty($this->attributes['logo'])) {
            return null;
        }

        return Storage::url('logos/' . $this->attributes['logo']);
    }

    protected function setLinkAttribute(string $value): void
    {
        if (!Str::startsWith($value, ['http://', 'https://'])) {
            $this->attributes['link'] = 'https://' . $value;
        } else {
            $this->attributes['link'] = $value;
        }
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logos')
            ->singleFile();
    }
}

// namespace App\Models;

// use App\Models\Traits\BelongsToShop;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Relations\BelongsTo;
// use Illuminate\Support\Facades\Storage;
// use Illuminate\Support\Str;
// use Spatie\MediaLibrary\HasMedia;
// use Spatie\MediaLibrary\InteractsWithMedia;

// class NavigationLogoHeader extends ShopModel implements HasMedia
// {
//      use HasFactory, BelongsToShop, InteractsWithMedia;
//     protected $fillable = [
//         'logo',
//         'link',
//         'shop_id',
//     ];

//     /**
//      * Get the URL for the logo.
//      */
//     protected function getLogoUrlAttribute(): ?string
//     {
//         $media = $this->getFirstMedia('logos');
        
//         if ($media) {
//             return $media->getUrl();
//         }

//         // Return null if the 'logo' attribute is empty, to prevent errors.
//         if (empty($this->attributes['logo'])) {
//             return null;
//         }

//         return Storage::url('logos/' . $this->attributes['logo']);
//     }

//     /**
//      * Mutator to ensure the link has a valid protocol prefix.
//      */
//     protected function setLinkAttribute(string $value): void
//     {
//         if (!Str::startsWith($value, ['http://', 'https://'])) {
//             $this->attributes['link'] = 'https://' . $value;
//         } else {
//             $this->attributes['link'] = $value;
//         }
//     }

//     public function shop(): BelongsTo
//     {
//         return $this->belongsTo(Shop::class);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Media Library
//     |--------------------------------------------------------------------------
//     */
//     public function registerMediaCollections(): void
//     {
//         $this->addMediaCollection('logos')
//             ->singleFile();
//     }
// }
