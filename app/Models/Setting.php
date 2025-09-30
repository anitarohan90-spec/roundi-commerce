<?php

namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class Setting extends ShopModel
{
    use HasFactory, BelongsToShop;

    protected $fillable = ['key', 'value', 'shop_id'];

    /**
     * Clear settings cache on save or delete.
     */

    protected static function boot()
    {
        parent::boot();

        static::saved(function ($setting) {
            Cache::forget("shop_setting_{$setting->shop_id}_{$setting->key}");
        });

        static::deleted(function ($setting) {
            Cache::forget("shop_setting_{$setting->shop_id}_{$setting->key}");
        });
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
}




