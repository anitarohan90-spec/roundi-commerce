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
        $shops = Shop::all();
        $productsByCategory = config('starter-kit.products');

        foreach ($shops as $shop) {
            // Clear old products for this shop
            Product::where('shop_id', $shop->id)->delete();

            $categories = Category::where('shop_id', $shop->id)->get();

            foreach ($categories as $category) {
                // ✅ use slug as lookup
                $products = collect($productsByCategory[$category->slug] ?? [])
                    ->take(6);

                foreach ($products as $p) {
                    Product::create([
                        'shop_id'     => $shop->id,
                        'category_id' => $category->id,
                        'name'        => $p['name'],
                        'unit_price'  => $p['unit_price'],
                        'description' => $p['description'],
                        'image'       => $p['image'],
                    ]);
                }
            }
        }

        $this->command->info('✅ Seeded up to 6 products per category for each shop.');
    }
}
