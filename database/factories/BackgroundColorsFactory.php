<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BackgroundColors>
 */
class BackgroundColorsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bg_color' => $this->faker->safeHexColor(),
            'bg_color1' => $this->faker->safeHexColor(),
            'bg_color2' => $this->faker->safeHexColor(),
            'bg_color3' => $this->faker->safeHexColor(),
        ];
    }
}
