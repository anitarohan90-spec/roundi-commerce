<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\Shop;
use App\Models\Product;

ini_set('memory_limit', '512M');

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $productsByCategory = config('starter-kit.products');

        Shop::all()->each(function ($shop) use ($productsByCategory) {
            $categories = $shop->categories; 

            foreach ($categories as $category) {
                $products = collect($productsByCategory[$category->slug] ?? [])->take(6);

                foreach ($products as $p) {
                    $product = Product::updateOrCreate(
                        [
                            'shop_id' => $shop->id,
                            'name'    => $p['name'],
                        ],
                        [
                            'category_id' => $category->id,
                            'unit_price'  => $p['unit_price'],
                            'description' => $p['description'],
                            'image'       => $p['image'],
                        ]
                    );

                    // Sync files directly to media collections during database seeding routines
                    if (!empty($p['image']) && !$product->hasMedia('images')) {
                        $localPath = Storage::disk('public')->path(ltrim($p['image'], '/'));
                        if (file_exists($localPath)) {
                            $product->addMedia($localPath)->preservingOriginal()->toMediaCollection('images');
                        }
                    }
                }
            }
        });

        $this->command->info('✅ Seeded products linked to shop-specific categories and media collections.');
    }
}

// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use App\Models\Shop;
// use App\Models\Product;
// use App\Models\Category;

// // Increase memory limit for image processing
// ini_set('memory_limit', '512M');

// class ProductSeeder extends Seeder
// {
    
//     public function run(): void
//     {
//         // 1. Get the products from your config
//         $productsByCategory = config('starter-kit.products');

//         // 2. Loop through shops to ensure products belong to the right owner
//         Shop::all()->each(function ($shop) use ($productsByCategory) {
            
//             // 3. Get all categories for THIS specific shop
//             $categories = $shop->categories; 

//             foreach ($categories as $category) {
//                 // Use the category slug to find matching products in your config
//                 $products = collect($productsByCategory[$category->slug] ?? [])->take(6);

//                 foreach ($products as $p) {
//                     // 4. Use updateOrCreate to prevent duplicate products 
//                     // and keep IDs stable.
//                     Product::updateOrCreate(
//                         [
//                             'shop_id' => $shop->id,
//                             'name'    => $p['name'],
//                         ],
//                         [
//                             'category_id' => $category->id,
//                             'unit_price'  => $p['unit_price'],
//                             'description' => $p['description'],
//                             'image'       => $p['image'],
//                             // slug will be handled by Spatie/Sluggable in the Product model
//                         ]
//                     );
//                 }
//             }
//         });

//         $this->command->info('✅ Seeded products linked to shop-specific categories.');
//     }
// }
