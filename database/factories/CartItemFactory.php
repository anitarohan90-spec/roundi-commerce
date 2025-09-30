<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CartItemFactory extends Factory
{
    protected $model = CartItem::class;

    public function definition(): array
    {
        return [
            'cart_id' => Cart::factory(),
            'product_id' => Product::factory(),
            'qty' => $this->faker->numberBetween(1, 5),
            'guest_cart_token' => Str::uuid(),
            'unit_price' => $this->faker->randomFloat(2, 50, 500),
            'line_total' => $this->faker->randomFloat(2, 50, 500),  
        ];
    }
}
