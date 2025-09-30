<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->unique()->phoneNumber(),
            'email_verified_at' => now(),
            'avatar' => null,
            'profile_photo' => null,
            'role' => $this->faker->randomElement(['customer', 'admin', 'driver']),
            'is_online' => $this->faker->boolean(20), // 20% chance of being online
            'password' => Hash::make('password'),
            'latitude' => $this->faker->latitude(),
            'longitude' => $this->faker->longitude(),
            'license_number' => null,
            'vehicle_type' => null,
            'vehicle_plate' => null,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the user is an admin.
     *
     * @return static
     */
    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => 'admin',
        ]);
    }

    /**
 * Indicate that the user is a customer.
 *
 * @return static
 */
public function customer(): static
{
    return $this->state(fn () => [
        'role' => 'customer',
        'license_number' => null,
        'vehicle_type' => null,
        'vehicle_plate' => null,
    ]);
}

    /**
     * Indicate that the user is a driver.
     *
     * @return static
     */
    public function driver(): static
    {
        // This state ensures that when you create a driver,
        // the required fields for that role are populated.
        return $this->state(fn (array $attributes) => [
            'role' => 'driver',
            'license_number' => 'DL-' . Str::upper(Str::random(5)),
            'vehicle_type' => $this->faker->randomElement(['bicycle', 'motorcycle', 'car']),
            'vehicle_plate' => Str::upper(Str::random(2)) . '-' . $this->faker->randomNumber(4),
        ]);
    }
}
