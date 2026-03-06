<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cart;
use App\Models\User;
use App\Models\Shop;
use App\Models\Product;
use App\Models\CartItem;

class TenantCartSeeder extends Seeder
{
    public function run(): void
    {
        $shops = Shop::all();

        foreach ($shops as $shop) {
            // Create demo customer for this shop if not exists
            $customer = User::firstOrCreate(
                [
                    'email'   => "cart+{$shop->id}@example.com",
                    'shop_id' => $shop->id,
                ],
                [
                    'name'     => "Cart Demo User {$shop->name}",
                    'password' => bcrypt('password'),
                    'role'     => User::ROLE_CUSTOMER,
                ]
            );

            // Create a cart for this customer
            $cart = Cart::firstOrCreate(
                [
                    'user_id' => $customer->id,
                    'shop_id' => $shop->id,
                ],
                [
                    'session_id' => null,
                ]
            );

            // Add some items to the cart if the shop has products
            if ($shop->products()->count() > 0 && $cart->items()->count() === 0) {
                $products = $shop->products()->take(3)->get();
                
                foreach ($products as $product) {
                    CartItem::create([
                        'cart_id'    => $cart->id,
                        'product_id' => $product->id,
                        'qty'        => rand(1, 3),
                        'unit_price' => $product->unit_price,
                        'shop_id'    => $shop->id,
                    ]);
                }
            }

            // Create a guest cart for this shop
            $guestCart = Cart::firstOrCreate(
                [
                    'session_id' => "guest_session_{$shop->id}",
                    'shop_id'    => $shop->id,
                ],
                [
                    'user_id' => null,
                ]
            );

            // Add items to guest cart if empty
            if ($shop->products()->count() > 0 && $guestCart->items()->count() === 0) {
                $products = $shop->products()->take(2)->get();
                
                foreach ($products as $product) {
                    CartItem::create([
                        'cart_id'    => $guestCart->id,
                        'product_id' => $product->id,
                        'qty'        => 1,
                        'unit_price' => $product->unit_price,
                        'shop_id'    => $shop->id,
                    ]);
                }
            }

            $this->command->info("✅ Carts seeded for shop: {$shop->name}");
        }
    }
}
