<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class FeaturedProductSeeder extends Seeder
{
    /**
     * Run the database seeds to mark 6 real products across shops as featured.
     */
    public function run(): void
    {
        // Reset featured status across all products
        Product::query()->update(['is_featured' => false]);

        // Loop through each shop and feature products within that shop
        \App\Models\Shop::all()->each(function ($shop) {
            Product::where('shop_id', $shop->id)
                ->latest('id')
                ->take(6)
                ->get()
                ->each(function ($product) {
                    $product->update(['is_featured' => true]);
                });
        });

        $this->command->info("✅ Featured 6 shop-specific products per shop without using factories.");
    }
}
