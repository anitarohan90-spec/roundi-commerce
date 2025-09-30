<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrderItem;
use App\Models\Product;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        // Get a product (first one for example)
        $product = Product::first();

        if (! $product) {
            $this->command->error("⚠️ No products found. Please run ProductSeeder first.");
            return;
        }
    }
}
