<?php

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

