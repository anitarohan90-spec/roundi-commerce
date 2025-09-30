<?php

namespace Database\Factories;

use App\Models\SiteFooter;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiteFooterFactory extends Factory
{
    protected $model = SiteFooter::class;

    public function definition(): array
    {
        return [
            'logo' => $this->faker->imageUrl(200, 200, 'logo', true), // random logo
            'link' => $this->faker->url(),                           // random link
            'footer_text' => $this->faker->sentence(6),               // sample footer text
            'bg_color' => $this->faker->safeHexColor(),
        ];
    }
}
