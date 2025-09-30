<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ShopOwnerSeeder extends Seeder
{
    public function run(): void
    {
        $shopOwners = [
            [
                'name'  => 'Alice Mwangi',
                'email' => 'alice.shop@gmail.com',
                'phone' => '+254 700-111-111',
            ],
            [
                'name'  => 'James Kariuki',
                'email' => 'james.shop@gmail.com',
                'phone' => '+254 700-222-222',
            ],
            [
                'name'  => 'Mary Atieno',
                'email' => 'mary.shop@gmail.com',
                'phone' => '+254 700-333-333',
            ],
            [
                'name'  => 'Peter Otieno',
                'email' => 'peter.shop@gmail.com',
                'phone' => '+254 700-444-444',
            ],
        ];

        foreach ($shopOwners as $owner) {
            User::updateOrCreate(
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
        }
    }
}
