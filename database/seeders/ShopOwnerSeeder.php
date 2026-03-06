<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Shop;

class ShopOwnerSeeder extends Seeder
{
    public function run(): void
    {
        $shopOwners = [
            [
                'name'  => 'Alice Mwangi',
                'email' => 'alice@raondi-commerce.test',
                'phone' => '+254 700-111-001',
                'password' => Hash::make('password123'),
                'role' => 'shop_owner',
            ],
            [
                'name'  => 'James Kariuki',
                'email' => 'james@raondi-commerce.test',
                'phone' => '+254 700-222-002',
                'password' => Hash::make('password123'),
                'role' => 'shop_owner',
            ],
            [
                'name'  => 'Mary Atieno',
                'email' => 'mary@raondi-commerce.test',
                'phone' => '+254 700-333-003',
                'password' => Hash::make('password123'),
                'role' => 'shop_owner',
            ],
            [
                'name'  => 'Otieno Fresh Produce',
                'email' => 'otieno@raondi-commerce.test',
                'phone' => '+254 700-444-004',
                'password' => Hash::make('password123'),
                'role' => 'shop_owner',
            ],
        ];

        foreach ($shopOwners as $owner) {
            $user = User::updateOrCreate(
                ['email' => $owner['email']], // lookup by email
                [
                    'name'              => $owner['name'],
                    'phone'             => $owner['phone'],
                    'role'              => User::ROLE_SHOP_OWNER,
                    'password'          => Hash::make('password123'), // ⚠️ change in production
                    'email_verified_at' => now(),
                    'is_online'         => true,
                ]
            );
            
            // Create a shop for each owner (only if they don't have one)
            if (!$user->ownedShop) {
                Shop::create([
                    'name' => $user->name . "'s Shop",
                    'slug' => strtolower(str_replace(' ', '-', $user->name)),
                    'owner_id' => $user->id,
                    'is_active' => true,
                    'phone' => $user->phone,
                ]);
            }
        }
    }
}
