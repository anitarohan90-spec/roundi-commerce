<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends ShopModel
{
    use HasFactory, BelongsToShop;

    protected $fillable = [
        'number', 'shop_id', 'customer_id', 'cart_id', 'user_id',
        'name', 'email', 'phone', 'address', 'status',
        'subtotal', 'discount_amount', 'total',
        'payment_method', 'provider_ref', 'order_date', 'meta',
    ];

    protected $casts = [
        'status'     => OrderStatus::class,
        'meta'       => 'array',
        'order_date' => 'datetime',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recalculateTotals(): void
    {
        $subtotal = $this->items()->sum('subtotal');
        $discount = $this->discount_amount ?? 0;

        $this->updateQuietly([
            'subtotal' => $subtotal,
            'total'    => $subtotal - $discount,
        ]);
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }
}
