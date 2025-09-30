<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Export extends ShopModel
{
    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
}
