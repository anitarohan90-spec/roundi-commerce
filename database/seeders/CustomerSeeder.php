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
            ['name' => 'Alice Mwangi',      'email' => 'alice.customer@example.com',      'phone' => '+254 723-555-101'],
            ['name' => 'Brian Otieno',      'email' => 'brian.customer@example.com',      'phone' => '+254 723-555-102'],
            ['name' => 'Carol Wanjiru',     'email' => 'carol.customer@example.com',     'phone' => '+254 723-555-103'],
            ['name' => 'Daniel Kamau',      'email' => 'daniel.customer@example.com',    'phone' => '+254 723-555-104'],
            ['name' => 'Evelyn Njeri',      'email' => 'evelyn.customer@example.com',    'phone' => '+254 723-555-105'],
            ['name' => 'Francis Muriuki',   'email' => 'francis.customer@example.com',   'phone' => '+254 723-555-106'],
            ['name' => 'Grace Atieno',      'email' => 'grace.customer@example.com',      'phone' => '+254 723-555-107'],
            ['name' => 'Henry Kinyua',      'email' => 'henry.customer@example.com',      'phone' => '+254 723-555-108'],
            ['name' => 'Irene Wairimu',     'email' => 'irene.customer@example.com',     'phone' => '+254 723-555-109'],
            ['name' => 'James Ndungu',      'email' => 'james.customer@example.com',      'phone' => '+254 723-555-110'],
            ['name' => 'Kevin Mutiso',      'email' => 'kevin.customer@example.com',      'phone' => '+254 723-555-111'],
            ['name' => 'Lucy Nyambura',     'email' => 'lucy.customer@example.com',     'phone' => '+254 723-555-112'],
            ['name' => 'Michael Kariuki',   'email' => 'michael.customer@example.com',   'phone' => '+254 723-555-113'],
            ['name' => 'Nancy Wanjala',     'email' => 'nancy.customer@example.com',     'phone' => '+254 723-555-114'],
            ['name' => 'Oscar Kimani',      'email' => 'oscar.customer@example.com',      'phone' => '+254 723-555-115'],
        ];

        $shops = Shop::all();

        if ($shops->isEmpty()) {
            $this->command->warn('⚠️ No shops found. Run ShopSeeder first.');
            return;
        }

        foreach ($shops as $shop) {
            foreach (collect($customers)->take(5) as $customer) {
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
