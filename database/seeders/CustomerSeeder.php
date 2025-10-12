<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Shop;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'Alice Mwangi',  'email' => 'alice.customer@example.com',  'phone' => '+254 723-555-101'],
            ['name' => 'Brian Otieno',  'email' => 'brian.customer@example.com',  'phone' => '+254 723-555-102'],
            ['name' => 'Carol Wanjiru', 'email' => 'carol.customer@example.com',  'phone' => '+254 723-555-103'],
            ['name' => 'Daniel Kamau',  'email' => 'daniel.customer@example.com', 'phone' => '+254 723-555-104'],
            ['name' => 'Evelyn Njeri',  'email' => 'evelyn.customer@example.com', 'phone' => '+254 723-555-105'],
        ];

        $shops = Shop::all();

        if ($shops->isEmpty()) {
            $this->command->warn('⚠️ No shops found. Run ShopSeeder first.');
            return;
        }

        foreach ($shops as $shop) {
            foreach ($customers as $customer) {
                User::updateOrCreate(
                    [
                        'email'   => "{$shop->slug}-{$customer['email']}", // unique per shop
                        'shop_id' => $shop->id,
                    ],
                    [
                        'name'              => $customer['name'],
                        'phone' => $customer['phone'] . " ({$shop->id})",
                        'email'             => "{$shop->slug}-{$customer['email']}",

                        'password'          => Hash::make(env('SEED_USER_PASSWORD', 'password')),
                        'role'              => User::ROLE_CUSTOMER,
                        'avatar'            => null,
                        'email_verified_at' => now(),
                        'shop_id'           => $shop->id,
                    ]
                );
            }

            $this->command->info("✅ Seeded customers for shop: {$shop->name}");
        }
    }
}
