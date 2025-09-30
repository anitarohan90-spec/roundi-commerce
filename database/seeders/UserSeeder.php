<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cart;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Only truncate carts (safe to avoid FK issues)
        Cart::truncate();

        $users = [

            // --- SUPER ADMINS ---
            [
                'name'  => 'David Kuria',
                'email' => 'davidkuria@gmail.com',
                'phone' => '+254 723-555-010',
                'role'  => User::ROLE_SUPER_ADMIN,
            ],
            [
                'name'  => 'Bernard',
                'email' => 'bernard@gmail.com',
                'phone' => '+254 723-555-020',
                'role'  => User::ROLE_SUPER_ADMIN,
            ],

            // --- ADMIN ---
            [
                'name'  => 'System Admin',
                'email' => 'admin@example.com',
                'phone' => '+254 723-555-030',
                'role'  => User::ROLE_ADMIN,
            ],

            // --- DRIVER ---
            [
                'name'           => 'John Driver',
                'email'          => 'driver@example.com',
                'phone'          => '+254 723-555-050',
                'role'           => User::ROLE_DRIVER,
                'latitude'       => -1.2921,
                'longitude'      => 36.8219,
                'license_number' => 'DL-40385',
                'vehicle_type'   => 'bicycle',
                'vehicle_plate'  => 'BW-5434',
            ],

            // --- CUSTOMERS ---
            [
                'name'  => 'Jane Customer',
                'email' => 'customer@example.com',
                'phone' => '+254 723-555-060',
                'role'  => User::ROLE_CUSTOMER,
            ],
            [
                'name'  => 'Peter Kamau',
                'email' => 'peter.kamau@gmail.com',
                'phone' => '+254 723-555-061',
                'role'  => User::ROLE_CUSTOMER,
            ],
            [
                'name'  => 'Mary Wanjiku',
                'email' => 'mary.wanjiku@gmail.com',
                'phone' => '+254 723-555-062',
                'role'  => User::ROLE_CUSTOMER,
            ],
            [
                'name'  => 'Joseph Otieno',
                'email' => 'joseph.otieno@gmail.com',
                'phone' => '+254 723-555-063',
                'role'  => User::ROLE_CUSTOMER,
            ],
            [
                'name'  => 'Angela Njeri',
                'email' => 'angela.njeri@gmail.com',
                'phone' => '+254 723-555-064',
                'role'  => User::ROLE_CUSTOMER,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']], // lookup
                [
                    'name'              => $userData['name'],
                    'phone'             => $userData['phone'],
                    'role'              => $userData['role'],
                    'password'          => Hash::make('password'), // ⚠️ change in prod
                    'avatar'            => $userData['avatar'] ?? null,
                    'profile_photo'     => $userData['profile_photo'] ?? null,
                    'latitude'          => $userData['latitude'] ?? null,
                    'longitude'         => $userData['longitude'] ?? null,
                    'license_number'    => $userData['license_number'] ?? null,
                    'vehicle_type'      => $userData['vehicle_type'] ?? null,
                    'vehicle_plate'     => $userData['vehicle_plate'] ?? null,
                    'remember_token'    => Str::random(10),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
