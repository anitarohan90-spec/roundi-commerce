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
class OrderItem extends Model
{
    use HasFactory,BelongsToShop;
    protected $fillable = ['order_id', 'product_id', 'qty', 'unit_price', 'subtotal',];
    protected $casts = ['qty' => 'decimal:2', 'unit_price' => 'decimal:2', 'subtotal' => 'decimal:2',]; /* |-------------------------------------------------------------------------- | Relationships |-------------------------------------------------------------------------- */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    /**
     * Get the shop that owns the product.
     */
    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    } /* |-------------------------------------------------------------------------- | Events |-------------------------------------------------------------------------- */
    protected static function booted(): void
    {
        static::saving(function (OrderItem $item) {
            $qty   = (string) ($item->qty ?? '0');
            $price = (string) ($item->unit_price ?? '0.00');

            $item->subtotal = bcmul($qty, $price, 2);
        });

        static::created(fn(OrderItem $item) => $item->order?->recalculateTotals());
        static::updated(fn(OrderItem $item) => $item->order?->recalculateTotals());
        static::deleted(fn(OrderItem $item) => $item->order?->recalculateTotals());
    }

    /* |-------------------------------------------------------------------------- | Scopes |-------------------------------------------------------------------------- */
    public function scopeForOrder($query, $orderId)
    {
        return $query->where('order_id', $orderId);
    } /* |-------------------------------------------------------------------------- | Accessors |-------------------------------------------------------------------------- */
    public function getFormattedUnitPriceAttribute(): string
    {
        return number_format((float) $this->unit_price, 2);
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return number_format((float) $this->subtotal, 2);
    }
}
