<?php

namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class Header extends ShopModel
{
    use HasFactory, BelongsToShop;

    protected $fillable = [
        'shop_name',
        'status_text',
        'contact_title',
        'description',
        'phone',
        'website',
        'instagram',
        'address',
        'status_color',
        'bg_color',
        'bg_color1',
        'bg_color4',
    ];

    /**
     * Accessor to check if shop is open.
     */
    public function getIsOpenAttribute(): bool
    {
        return $this->status_text === 'Open all day';
    }

    /**
     * Mutator to set shop status by boolean.
     */
    public function setIsOpenAttribute($value): void
    {
        $this->status_text = $value ? 'Open all day' : 'Closed';
    }

    protected static function booted(): void
    {
        static::saved(fn() => Cache::forget('header_theme'));
        static::deleted(fn() => Cache::forget('header_theme'));
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
}
