<?php

namespace Database\Factories;

use App\Models\CollectionPoint;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DriverFactory extends Factory
{
    protected $model = Driver::class;

    public function definition(): array
    {
        return [
            // Always create a user with role = driver
            'user_id' => User::factory()->state([
                'role' => 'driver',
            ]),

            'license_number'      => $this->faker->unique()->bothify('DL-#####'),
            'vehicle_type'        => $this->faker->randomElement(['Toyota Fielder', 'Isuzu D-Max', 'Ford Ranger']),
            'vehicle_plate'       => $this->faker->unique()->bothify('K?? ####A'),
            'address'             => $this->faker->address(),

            // Ensure driver is attached to a valid collection point
            'collection_point_id' => CollectionPoint::factory(),

            'latitude'            => $this->faker->latitude(),
            'longitude'           => $this->faker->longitude(),

            'is_available'        => $this->faker->boolean(80),
            'is_online'           => $this->faker->boolean(80),
        ];
    }
}
