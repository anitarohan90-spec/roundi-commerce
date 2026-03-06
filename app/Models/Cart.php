<?php


namespace App\Models;
use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory,BelongsToShop;

    // app/Models/Cart.php
protected $fillable = ['user_id', 'session_id', 'shop_id'];
    /** * User who owns this cart (nullable for guests). */ public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    /** * Items inside the cart. */ public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
    /** * Calculate total cart value (DB aggregation). */ public function getTotalAttribute(): float
    {
        return (float) $this->items()->sum('subtotal');
    }
}
