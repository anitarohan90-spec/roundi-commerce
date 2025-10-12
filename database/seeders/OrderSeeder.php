<?php

// namespace Database\Seeders;

// use App\Models\Order;
// use App\Models\OrderItem;
// use App\Models\Shop;
// use App\Models\User;
// use Filament\Facades\Filament;
// use Illuminate\Database\Seeder;
// use Illuminate\Support\Str;

// class OrderSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         // Eager load relationships for better performance 🚀
//         $shops = Shop::with(['owner', 'products'])->get();

//         if ($shops->isEmpty()) {
//             $this->command->warn('⚠️ No shops found. Please run the ShopSeeder first.');
//             return;
//         }

//         foreach ($shops as $shop) {
//             // --- FIX FOR CLI CONTEXT ---
//             // 1. Ensure the shop has an owner to log in.
//             if (! $shop->owner) {
//                 $this->command->error("❌ Skipping shop '{$shop->name}' because it has no owner assigned.");
//                 continue;
//             }

//             // 2. Log in the shop owner to provide the necessary user context for Filament events.
//             Filament::auth()->login($shop->owner);

//             // 3. Set the current shop as the active tenant. This will now work without errors.
//             Filament::setTenant($shop);
//             // --- END FIX ---

//             $this->command->warn("🛍️ Seeding orders for shop: {$shop->name}");

//             // Create or fetch a demo customer for this specific shop
//             $customer = User::firstOrCreate(
//                 ['email' => "demo+{$shop->id}@gmail.com", 'shop_id' => $shop->id],
//                 [
//                     'name'     => "Demo Customer {$shop->name}",
//                     'password' => bcrypt('password'),
//                     'role'     => User::ROLE_CUSTOMER,
//                     'phone'    => '+254' . rand(700000000, 799999999),
//                 ]
//             );

//             $products = $shop->products;

//             if ($products->isEmpty()) {
//                 $this->command->warn("⚠️ No products found for {$shop->name}. Skipping order creation.");
//                 continue;
//             }

//             $ordersData = [
//                 ['name' => 'John Doe', 'email' => "john+{$shop->id}@example.com", 'status' => 'pending', 'payment_method' => 'mpesa'],
//                 ['name' => 'Jane Smith', 'email' => "jane+{$shop->id}@example.com", 'status' => 'paid', 'payment_method' => 'pesapal'],
//                 ['name' => 'David W', 'email' => "david+{$shop->id}@example.com", 'status' => 'completed', 'payment_method' => 'mpesa'],
//             ];

//             foreach ($ordersData as $i => $data) {
//                 $providerRef = "TXN-{$shop->id}-" . Str::padLeft($i + 1, 3, '0');

//                 // The `withoutGlobalScopes()` is no longer needed because the tenant is set correctly.
//                 $order = Order::updateOrCreate(
//                     ['provider_ref' => $providerRef, 'shop_id' => $shop->id],
//                     [
//                         'customer_id'    => $customer->id,
//                         'user_id'        => $customer->id,
//                         'name'           => $data['name'],
//                         'email'          => $data['email'],
//                         'phone'          => '+254' . rand(700000000, 799999999),
//                         'address'        => 'Nairobi, Kenya',
//                         'status'         => $data['status'],
//                         'subtotal'       => 0,
//                         'discount_amount'=> 0,
//                         'total'          => 0,
//                         'payment_method' => $data['payment_method'],
//                         'order_date'     => now()->subDays(rand(1, 5)),
//                         'number'         => strtoupper("ORD-{$shop->id}-" . str_pad($i + 1, 4, '0', STR_PAD_LEFT)),
//                         'meta'           => ['ip' => '127.0.0.1', 'user_agent' => 'SeederBot/1.0'],
//                     ]
//                 );

//                 if ($order->items()->doesntExist()) {
//                     $subtotal = 0;
//                     $selectedProducts = $products->shuffle()->take(rand(1, 3));

//                     foreach ($selectedProducts as $product) {
//                         $qty = rand(1, 2);
//                         $lineTotal = $qty * (float)$product->price;

//                         OrderItem::create([
//                             'order_id'   => $order->id,
//                             'product_id' => $product->id,
//                             'qty'        => $qty,
//                             'unit_price' => $product->price,
//                             'subtotal'   => $lineTotal,
//                             'total'      => $lineTotal,
//                         ]);

//                         $subtotal += $lineTotal;
//                     }

//                     $discount = round($subtotal * 0.1, 2);

//                     $order->update([
//                         'subtotal'        => $subtotal,
//                         'discount_amount' => $discount,
//                         'total'           => $subtotal - $discount,
//                     ]);
//                 }
//             }

//             $this->command->info("✅ Orders successfully seeded for shop: {$shop->name}");
//         }

//         // Clean up the application state after the seeder is finished.
//         Filament::auth()->logout();
//         Filament::forgetCurrentTenant();
//     }
// }

// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use App\Models\Order;
// use App\Models\User;
// use App\Models\Product;
// use App\Models\OrderItem;
// use App\Models\Shop;
// use Illuminate\Support\Str;
// use Filament\Facades\Filament; // ✅ 1. Import the Filament facade

// class OrderSeeder extends Seeder
// {
//     public function run(): void
//     {
//         $shops = Shop::with('products')->get();

//         if ($shops->isEmpty()) {
//             $this->command->warn('⚠️ No shops found. Run ShopSeeder first.');
//             return;
//         }

//         foreach ($shops as $shop) {
//             // ✅ 2. Set the current shop as the tenant for this loop iteration.
//             // This ensures all subsequent code runs within the context of this shop.
//             Filament::setTenant($shop);

//             $this->command->warn("🛍️ Seeding orders for shop: {$shop->name}");

//             // Create or fetch demo customer for this specific shop
//             $customer = User::firstOrCreate(
//                 ['email' => "demo+{$shop->id}@gmail.com", 'shop_id' => $shop->id],
//                 [
//                     'name' => "Demo Customer {$shop->name}",
//                     'password' => bcrypt('password'),
//                     'role' => User::ROLE_CUSTOMER,
//                     'phone' => '+254' . rand(700000000, 799999999),
//                 ]
//             );

//             $products = $shop->products;

//             if ($products->isEmpty()) {
//                 $this->command->warn("⚠️ No products found for {$shop->name}. Run ProductSeeder first.");
//                 continue;
//             }

//             $ordersData = [
//                 ['name' => 'John Doe', 'email' => "john+{$shop->id}@example.com", 'status' => 'pending', 'payment_method' => 'mpesa'],
//                 ['name' => 'Jane Smith', 'email' => "jane+{$shop->id}@example.com", 'status' => 'paid', 'payment_method' => 'pesapal'],
//                 ['name' => 'David W', 'email' => "david+{$shop->id}@example.com", 'status' => 'completed', 'payment_method' => 'mpesa'],
//             ];

//             foreach ($ordersData as $i => $data) {
//                 $providerRef = "TXN-{$shop->id}-" . Str::padLeft($i + 1, 3, '0');

//                 // ✅ 3. We can now remove `withoutGlobalScopes()` because the tenant is set.
//                 $order = Order::updateOrCreate(
//                     ['provider_ref' => $providerRef, 'shop_id' => $shop->id],
//                     [
//                         'customer_id' => $customer->id,
//                         'user_id' => $customer->id,
//                         'name' => $data['name'],
//                         'email' => $data['email'],
//                         'phone' => '+254' . rand(700000000, 799999999),
//                         'address' => 'Nairobi, Kenya',
//                         'status' => $data['status'],
//                         'subtotal' => 0, 'discount_amount' => 0, 'total' => 0,
//                         'payment_method' => $data['payment_method'],
//                         'order_date' => now()->subDays(rand(1, 5)),
//                         'number' => strtoupper("ORD-{$shop->id}-" . str_pad($i + 1, 4, '0', STR_PAD_LEFT)),
//                         'meta' => ['ip' => '127.0.0.1', 'user_agent' => 'SeederBot/1.0'],
//                     ]
//                 );

//                 if ($order->items()->count() === 0) {
//                     $subtotal = 0;
//                     $selectedProducts = $products->shuffle()->take(rand(1, 3));

//                     foreach ($selectedProducts as $product) {
//                         $qty = rand(1, 2);
//                         // Using optional() to avoid errors if price is null/invalid
//                         $lineTotal = $qty * (float)optional($product)->price;

//                         OrderItem::create([
//                             'order_id' => $order->id,
//                             'product_id' => $product->id,
//                             'qty' => $qty,
//                             'unit_price' => $product->price,
//                             'subtotal' => $lineTotal,
//                             'total' => $lineTotal,
//                         ]);

//                         $subtotal += $lineTotal;
//                     }

//                     $discount = round($subtotal * 0.1, 2);

//                     $order->update([
//                         'subtotal' => $subtotal,
//                         'discount_amount' => $discount,
//                         'total' => $subtotal - $discount,
//                     ]);
//                 }
//             }

//             $this->command->info("✅ Orders successfully seeded for shop: {$shop->name}");
//         }

//         // ✅ 4. Good practice: forget the tenant when the seeder is finished.
//         Filament::forgetCurrentTenant();
//     }
// }



namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Shop;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $shops = Shop::all();

        foreach ($shops as $shop) {
            // Ensure demo customer exists per shop
            $customer = User::firstOrCreate(
                [
                    'email'   => "demo+{$shop->id}@example.com",
                    'shop_id' => $shop->id,
                ],
                [
                    'name'     => "Demo Customer {$shop->name}",
                    'password' => bcrypt('password'),
                    'role'     => User::ROLE_CUSTOMER,
                ]
            );

            // Ensure the shop has products
            if ($shop->products()->count() === 0) {
                $shop->products()->createMany([
                    ['name' => 'Laptop Pro 15',  'slug' => "laptop-pro-15-{$shop->id}",  'unit_price' => 1200],
                    ['name' => 'Smartphone X',   'slug' => "smartphone-x-{$shop->id}",   'unit_price' => 800],
                    ['name' => 'Headphones',     'slug' => "headphones-{$shop->id}",     'unit_price' => 150],
                    ['name' => 'Office Chair',   'slug' => "office-chair-{$shop->id}",   'unit_price' => 250],
                    ['name' => 'Gaming Mouse',   'slug' => "gaming-mouse-{$shop->id}",   'unit_price' => 60],
                ]);
            }

            $products = $shop->products()->get();

            // Orders for this shop
            $ordersData = [
                ['name' => 'John Doe',    'email' => "john+{$shop->id}@example.com",   'status' => 'pending',    'payment_method' => 'mpesa',   'provider_ref' => "TXN-{$shop->id}-001"],
                ['name' => 'Jane Smith',  'email' => "jane+{$shop->id}@example.com",   'status' => 'paid',       'payment_method' => 'pesapal', 'provider_ref' => "TXN-{$shop->id}-002"],
                ['name' => 'Michael B',   'email' => "michael+{$shop->id}@example.com",'status' => 'processing', 'payment_method' => 'mpesa',   'provider_ref' => "TXN-{$shop->id}-003"],
                ['name' => 'Emily D',     'email' => "emily+{$shop->id}@example.com",  'status' => 'shipped',    'payment_method' => 'pesapal', 'provider_ref' => "TXN-{$shop->id}-004"],
                ['name' => 'David W',     'email' => "david+{$shop->id}@example.com",  'status' => 'completed',  'payment_method' => 'mpesa',   'provider_ref' => "TXN-{$shop->id}-005"],
            ];

            foreach ($ordersData as $index => $data) {
                // Avoid duplicates based on provider_ref per shop
                $order = Order::firstOrCreate(
                    ['provider_ref' => $data['provider_ref'], 'shop_id' => $shop->id],
                    [
                        'customer_id'    => $customer->id,
                        'user_id'        => $customer->id,
                        'name'           => $data['name'],
                        'email'          => $data['email'],
                        'phone'          => '+254700' . rand(111111, 999999),
                        'address'        => 'Kenya',
                        'status'         => $data['status'],
                        'subtotal'       => 0,
                        'discount_amount'=> 0,
                        'total'          => 0,
                        'payment_method' => $data['payment_method'],
                        'order_date'     => now()->subDays(5 - $index),
                        'shop_id'        => $shop->id,
                        'number'         => strtoupper("ORD-{$shop->id}-" . str_pad($index + 1, 4, '0', STR_PAD_LEFT)),
                        'meta'           => ['ip_address' => '127.0.0.1', 'user_agent' => 'SeederTestAgent/1.0'],
                    ]
                );

                // Attach products if not already attached
                if ($order->items()->count() === 0) {
                    $subtotal = 0;
                    $selectedProducts = $products->shuffle()->take(rand(1, 3));

                    foreach ($selectedProducts as $product) {
                        $qty = rand(1, 2);
                        $subtotalItem = $qty * $product->unit_price;

                        OrderItem::create([
                            'order_id'   => $order->id,
                            'product_id' => $product->id,
                            'qty'        => $qty,
                            'unit_price' => $product->unit_price,
                            'subtotal'   => $subtotalItem,
                            'total'      => $subtotalItem,
                        ]);

                        $subtotal += $subtotalItem;
                    }

                    $discount = round($subtotal * 0.1, 2);

                    $order->update([
                        'subtotal'        => $subtotal,
                        'discount_amount' => $discount,
                        'total'           => $subtotal - $discount,
                    ]);
                }
            }

            $this->command->info("✅ Orders seeded for shop: {$shop->name}");
        }
    }
}

