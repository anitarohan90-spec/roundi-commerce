<?php

namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class SiteFooter extends ShopModel
{
     use HasFactory,BelongsToShop;
    protected $fillable = [
        'logo',
        'link',
        'footer_text',
        'bg_color',
        'shop_id',
    ];

    protected function getLogoUrlAttribute(): string
    {
        return Storage::url($this->logo);
    }


    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
}
