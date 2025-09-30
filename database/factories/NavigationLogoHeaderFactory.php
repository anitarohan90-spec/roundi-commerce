<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\NavigationLogoHeader>
 */
class NavigationLogoHeaderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Note: Faker's imageUrl is great for testing but stores a remote URL.
            // For a local placeholder, you might manually set a path like 'logos/placeholder.png'
            'logo' => $this->faker->imageUrl(200, 50, 'logo'),
            'link' => '/',
        ];
    }
}