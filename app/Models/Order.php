<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Models\Traits\BelongsToShop;
use App\Services\WhatsAppService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends ShopModel
{
    use HasFactory, BelongsToShop;

    protected $fillable = [
        'number',
        'shop_id',
        'customer_id',
        'cart_id',
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'status',
        'subtotal',
        'discount_amount',
        'total',
        'payment_method',
        'provider_ref',
        'order_date',
        'meta',
    ];

    protected $casts = [
        'status'     => OrderStatus::class,
        'meta'       => 'array',
        'order_date' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Events
    |--------------------------------------------------------------------------
    */
    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $latestOrder = self::latest('id')->first();
            $nextId = $latestOrder ? $latestOrder->id + 1 : 1;

            $order->number = 'ORD-' . date('Y') . '-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
        });

        static::updated(function (Order $order) {
            if ($order->wasChanged('status')) {
                // ✅ WhatsApp notification
                if ($order->phone) {
                    app(WhatsAppService::class)->sendOrderStatusUpdate(
                        $order->phone,
                        $order->status,
                        $order->number
                    );
                }

                // ✅ Completed orders → increment product sales
                if ($order->status === OrderStatus::COMPLETED) {
                    foreach ($order->items as $item) {
                        $item->product()->increment('sales_count', $item->qty);
                    }
                }
            }
        });

        static::deleting(function (Order $order) {
            $order->items()->delete();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */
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

    public function getStatusColor(): string
    {
        return match ($this->status) {
            OrderStatus::PENDING    => 'gray',
            OrderStatus::PAID       => 'primary',
            OrderStatus::PROCESSING => 'info',
            OrderStatus::SHIPPED    => 'warning',
            OrderStatus::COMPLETED  => 'success',
            OrderStatus::CANCELLED  => 'danger',
            default                 => 'secondary',
        };
    }
}
