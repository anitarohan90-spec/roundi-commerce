<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        // Pick the first product (so no randomness).
        $product = Product::first();

        // Default quantity
        $qty = 1;

        return [
            'order_id'   => Order::factory(),   // Will attach to a new order if not overridden
            'product_id' => $product ? $product->id : null, // fallback if no product
            'qty'   => $qty,
            'unit_price'      => $product ? $product->unit_price : 0,
            'subtotal'   => $product ? $product->unit_price * $qty : 0,
            'total' => $product ? $product->unit_price * $qty : 0,
        ];
    }

    /**
     * Allow custom product & qty when using the factory.
     */
    public function forProduct(Product $product, int $qty = 1): static
    {
        return $this->state(fn (array $attributes) => [
            'product_id' => $product->id,
            'qty'   => $qty,
            'unit_price'      => $product->unit_price,
            'subtotal'   => $product->unit_price * $qty,
            'total' => $product->unit_price * $qty,
        ]);
    }
}
