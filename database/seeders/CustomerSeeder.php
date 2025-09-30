<?php 
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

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

        if (app()->bound(\App\Services\TenantService::class)) {
            $tenantId = app(\App\Services\TenantService::class)->getTenantId();

            foreach ($customers as $customer) {
                User::updateOrCreate(
                    [
                        'email'   => $customer['email'],
                        'shop_id' => $tenantId,
                    ],
                    [
                        'name'              => $customer['name'],
                        'phone'             => $customer['phone'],
                        'password'          => Hash::make(env('SEED_USER_PASSWORD', 'password')),
                        'role'              => User::ROLE_CUSTOMER,
                        'avatar'            => null,
                        'email_verified_at' => now(),
                        'shop_id'           => $tenantId,
                    ]
                );
            }

            $this->command->info("✅ Customers seeded for tenant shop ID: {$tenantId}");
        } else {
            $this->command->warn("⚠️ TenantService not bound — no customers were seeded.");
        }
    }
}
