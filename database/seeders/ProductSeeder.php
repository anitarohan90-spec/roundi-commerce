<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shop;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Get the products from your config
        $productsByCategory = config('starter-kit.products');

        // 2. Loop through shops to ensure products belong to the right owner
        Shop::all()->each(function ($shop) use ($productsByCategory) {
            
            // 3. Get all categories for THIS specific shop
            $categories = $shop->categories; 

            foreach ($categories as $category) {
                // Use the category slug to find matching products in your config
                $products = collect($productsByCategory[$category->slug] ?? [])->take(6);

                foreach ($products as $p) {
                    // 4. Use updateOrCreate to prevent duplicate products 
                    // and keep IDs stable.
                    Product::updateOrCreate(
                        [
                            'shop_id' => $shop->id,
                            'name'    => $p['name'],
                        ],
                        [
                            'category_id' => $category->id,
                            'unit_price'  => $p['unit_price'],
                            'description' => $p['description'],
                            'image'       => $p['image'],
                            // slug will be handled by Spatie/Sluggable in the Product model
                        ]
                    );
                }
            }
        });

        $this->command->info('✅ Seeded products linked to shop-specific categories.');
    }
}
// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use App\Models\Shop;
// use App\Models\Product;
// use App\Models\Category;

// class ProductSeeder extends Seeder
// {
//     public function run(): void
//     {
//         $shops = Shop::all();
//         $productsByCategory = config('starter-kit.products');

//         foreach ($shops as $shop) {
//             // Clear old products for this shop
//             Product::where('shop_id', $shop->id)->delete();

//             $categories = Category::where('shop_id', $shop->id)->get();

//             foreach ($categories as $category) {
//                 // ✅ use slug as lookup
//                 $products = collect($productsByCategory[$category->slug] ?? [])
//                     ->take(6);

//                 foreach ($products as $p) {
//                     Product::create([
//                         'shop_id'     => $shop->id,
//                         'category_id' => $category->id,
//                         'name'        => $p['name'],
//                         'unit_price'  => $p['unit_price'],
//                         'description' => $p['description'],
//                         'image'       => $p['image'],
//                     ]);
//                 }
//             }
//         }

//         $this->command->info('✅ Seeded up to 6 products per category for each shop.');
//     }
// }
