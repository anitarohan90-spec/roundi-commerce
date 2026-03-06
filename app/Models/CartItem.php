<?php

namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $qty
 * @property string $unit_price
 * @property string $subtotal
 */
class CartItem extends Model
{
    use HasFactory, BelongsToShop;
    protected $fillable = [
        'cart_id', 
        'product_id', 
        'shop_id', // Ensure this is included
        'qty', 
        'unit_price', 
        'subtotal',
        'guest_cart_token',
        'line_total',
        'tax_amount',
        'tax_rate',
        'discount_amount'
    ];


    protected $casts = ['qty' => 'decimal:2', 'unit_price' => 'decimal:2', 'subtotal' => 'decimal:2',]; /* |-------------------------------------------------------------------------- | Relationships |-------------------------------------------------------------------------- */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    /**
     * Get the shop that owns the product.
     */
    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    /* |-------------------------------------------------------------------------- | Events |-------------------------------------------------------------------------- */
    protected static function booted(): void
    {
        static::saving(function (CartItem $item) {
            // Use string + bcmath for precision
            $qty   = (string) ($item->qty ?? '0');
            $price = (string) ($item->unit_price ?? '0.00');

            $item->subtotal = bcmul($qty, $price, 2);
        });
    } /* |-------------------------------------------------------------------------- | Scopes |-------------------------------------------------------------------------- */
    public function scopeForCart($query, $cartId)
    {
        return $query->where('cart_id', $cartId);
    } /* |-------------------------------------------------------------------------- | Accessors |-------------------------------------------------------------------------- */
    public function getFormattedUnitPriceAttribute(): string
    {
        return number_format($this->unit_price, 2);
    }
    public function getFormattedSubtotalAttribute(): string
    {
        return number_format($this->subtotal, 2);
    }
}
