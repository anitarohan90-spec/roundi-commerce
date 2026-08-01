<?php

namespace App\Observers;

use App\Models\Shop;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ShopObserver
{
    public function created(Shop $shop): void
    {
        Log::info('ShopObserver created shop', ['shop_id' => $shop->id, 'slug' => $shop->slug]);
        
        $categories = config('starter-kit.categories', []);
        if (!is_iterable($categories)) {
            $categories = [];
        }

        $productsByCategory = config('starter-kit.products', []);
        if (!is_iterable($productsByCategory)) {
            $productsByCategory = [];
        }

        $categoryMap = [];

        foreach ($categories as $category) {
            $cat = Category::withoutGlobalScope('tenant')->updateOrCreate(
                [
                    'shop_id' => $shop->id,
                    'slug'    => Str::slug($category),
                ],
                ['name' => $category]
            );

            $categoryMap[$cat->slug] = $cat->id;
        }

        foreach ($productsByCategory as $slug => $products) {
            if (!isset($categoryMap[$slug])) {
                continue;
            }

            foreach ($products as $p) {
                $product = Product::withoutGlobalScope('tenant')->updateOrCreate(
                    [
                        'shop_id' => $shop->id,
                        'name'    => $p['name'],
                    ],
                    [
                        'category_id' => $categoryMap[$slug],
                        'unit_price'  => $p['unit_price'],
                        'description' => $p['description'],
                        'image'       => $p['image'],
                    ]
                );

                // Attach file to Spatie Media Library if specified and not already initialized
                if (!empty($p['image']) && !$product->hasMedia('images')) {
                    $localPath = Storage::disk('public')->path(ltrim($p['image'], '/'));
                    if (file_exists($localPath)) {
                        $product->addMedia($localPath)->preservingOriginal()->toMediaCollection('images');
                    }
                }
            }
        }
    }
}

// namespace App\Observers;
// use App\Models\Shop;
// use App\Models\Category;
// use App\Models\Product;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Str;

// class ShopObserver
// {
//     public function created(Shop $shop): void
//     {
//         Log::info('ShopObserver created shop', ['shop_id' => $shop->id, 'slug' => $shop->slug]);
//         /** @var array<int, string> $categories */
//         $categories = config('starter-kit.categories', []);
//         if (! is_iterable($categories)) {
//             $categories = [];
//         }

//         /** @var array<string, array<int, array<string, mixed>>> $productsByCategory */
//         $productsByCategory = config('starter-kit.products', []);
//         if (! is_iterable($productsByCategory)) {
//             $productsByCategory = [];
//         }

//         $categoryMap = [];

//         foreach ($categories as $category) {
//             $cat = Category::updateOrCreate(
//                 [
//                     'shop_id' => $shop->id,
//                     'slug'    => Str::slug($category),
//                 ],
//                 ['name' => $category]
//             );

//             $categoryMap[$cat->slug] = $cat->id;
//         }

//         foreach ($productsByCategory as $slug => $products) {
//             if (! isset($categoryMap[$slug])) {
//                 continue;
//             }

//             foreach ($products as $p) {
//                 Product::updateOrCreate(
//                     [
//                         'shop_id' => $shop->id,
//                         'name'    => $p['name'],
//                     ],
//                     [
//                         'category_id' => $categoryMap[$slug],
//                         'unit_price'  => $p['unit_price'],
//                         'description' => $p['description'],
//                         'image'       => $p['image'],
//                     ]
//                 );
//             }
//         }
//     }
// }
