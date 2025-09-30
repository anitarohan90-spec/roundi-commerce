<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'cart_id'      => null,
            'customer_id'  => \App\Models\User::factory(),
            'user_id'      => \App\Models\User::factory(),
            'name'         => $this->faker->name,
            'email'        => $this->faker->safeEmail,
            'phone'        => $this->faker->phoneNumber,
            'address'      => $this->faker->address,
            'status'       => $this->faker->randomElement([
                'pending','paid','processing','shipped','completed','cancelled'
            ]),
            'subtotal'        => 0,
            'discount_amount' => 0,
            'total'           => 0,
            'payment_method'  => $this->faker->randomElement(['mpesa','pesapal']),
            'provider_ref'    => strtoupper($this->faker->bothify('TXN#######')),
            'order_date'      => $this->faker->dateTimeBetween('-6 months', 'now'),
            'meta'            => [
                'ip_address' => $this->faker->ipv4,
                'user_agent' => $this->faker->userAgent,
            ],
        ];
    }
}
