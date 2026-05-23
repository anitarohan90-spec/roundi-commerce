<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'email' => 'Davidkuria@gmail.com',
                'name'  => 'David Kuria',
                'phone' => '+254 723-555-010',
                'role'  => User::ROLE_SUPER_ADMIN, // full access
            ],
            [
                'email' => 'bernard@gmail.com',
                'name'  => 'Bernard',
                'phone' => '+254 724-555-020',
                'role'  => User::ROLE_SUPER_ADMIN, // also superadmin
            ],
            [
                'email' => 'admin@example.com',
                'name'  => 'System Admin',
                'phone' => '+254 725-555-030',
                'role'  => User::ROLE_ADMIN, // normal admin
            ],
            
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']], // lookup
                [
                    'name'              => $admin['name'],
                    'phone'             => $admin['phone'],
                    'password'          => Hash::make('password'), // ⚠️ use env var in production
                    'role'              => $admin['role'],
                    'avatar'            => null,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
