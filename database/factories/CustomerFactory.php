<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{

    protected $model = Customer::class;

    public function definition(): array
    {
        return [
    'user_id' => User::factory()->state([
        'role' => User::ROLE_CUSTOMER,
    ]),
    'phone' => $this->faker->phoneNumber(),   // correct column name
    'email' => $this->faker->unique()->safeEmail(),
    'name' => $this->faker->name(),
    'city' => $this->faker->city(),
    'address' => $this->faker->streetAddress(),
    'latitude' => $this->faker->latitude(),
    'longitude' => $this->faker->longitude(),
];

    }
}
