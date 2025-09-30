<?php

namespace Database\Factories;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CartFactory extends Factory   // Fix class name
{
    protected $model = Cart::class;

    public function definition(): array
    {
        return [
           'session_id'      => Str::uuid()->toString(), // now works
            'customer_id'     => null,
            'user_id'         => null,
            'total'           => $this->faker->randomFloat(2, 100, 5000),
        ];
    }
}


