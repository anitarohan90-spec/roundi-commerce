<?php

namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class MarqueeMessage extends ShopModel
{
    use HasFactory, BelongsToShop;

    protected $fillable = [
        'text',
        'color',
        'shop_id',
    ];


    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
    protected static function booted(): void
    {
        static::saved(fn() => Cache::forget('marquee_messages'));
        static::deleted(fn() => Cache::forget('marquee_messages'));
    }
}
