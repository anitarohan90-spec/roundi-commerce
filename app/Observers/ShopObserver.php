<?php

namespace App\Observers;
use App\Models\Shop;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class ShopObserver
{
    public function created(Shop $shop): void
    {
        $categories = config('starter-kit.categories');
        $productsByCategory = config('starter-kit.products');

        $categoryMap = [];

        foreach ($categories as $category) {
            $cat = Category::updateOrCreate(
                [
                    'shop_id' => $shop->id,
                    'slug'    => Str::slug($category),
                ],
                ['name' => $category]
            );

            $categoryMap[$cat->slug] = $cat->id;
        }

        foreach ($productsByCategory as $slug => $products) {
            if (! isset($categoryMap[$slug])) {
                continue;
            }

            foreach ($products as $p) {
                Product::updateOrCreate(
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
            }
        }
    }
}
