<?php

namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class BackgroundColor extends ShopModel
{
    /** @use HasFactory<\Database\Factories\BackgroundColorFactory> */
    use HasFactory, BelongsToShop;

    protected $fillable = [
        'bg_color',
        'bg_color1',
        'bg_color2',
        'bg_color3',
        'bg_color4',
        'shop_id',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('background_theme');
        });

        static::deleted(function () {
            Cache::forget('background_theme');
        });
    }
}
