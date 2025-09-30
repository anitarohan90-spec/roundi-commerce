<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {

        $name = $this->faker->unique()->words(3, true);

        return [
            // 'featured_title' => $this->faker->sentence(4),
            // 'featured_sub_title' =>  $this->faker->sentence(4),
            // 'product_title' => $this->faker->sentence(4),
            'name'          => ucfirst($name),
            'slug'          => Str::slug($name) . '-' . Str::random(5),
            'description'   => $this->faker->paragraph,
            'category_id'   => $this->faker->randomElement(Category::all()->pluck('id')),
            'unit_price'    => $this->faker->randomFloat(2, 1000, 10000),
            'image'   => $this->faker->imageUrl(640, 480, 'tech', true),
            'is_featured'   => $this->faker->boolean(5),
        ];
    }
}
