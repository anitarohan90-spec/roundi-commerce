<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            /*
            |--------------------------------------------------------------------------
            | 1. FOUNDATION: Users, Owners, and Shops
            |--------------------------------------------------------------------------
            | These must come first because everything else links to a User or a Shop.
            */
            UserSeeder::class,      // System Admins/Staff
            ShopOwnerSeeder::class, // Creates Owners and their Shops
            ShopSeeder::class,      // Additional Shops if not created in OwnerSeeder
            CustomerSeeder::class,  // Users with the 'customer' role

            /*
            |--------------------------------------------------------------------------
            | 2. SHOP CONFIGURATION: Themes & Settings
            |--------------------------------------------------------------------------
            | Now that Shops exist, we set up their specific "Look & Feel".
            */
            SettingSeeder::class,
            NavigationLogoHeaderSeeder::class,
            HeaderSeeder::class,
            SiteFooterSeeder::class,
            BackgroundColorSeeder::class,
            MarqueeMessageSeeder::class,

            /*
            |--------------------------------------------------------------------------
            | 3. CATALOG: Categories & Products
            |--------------------------------------------------------------------------
            | Products require a Shop ID and a Category ID.
            */
            CategorySeeder::class,
            ProductSeeder::class,
            FeaturedProductSeeder::class,

            /*
            |--------------------------------------------------------------------------
            | 4. OPERATIONS: Collection Points, Drivers, Assignments
            |--------------------------------------------------------------------------
            | These require Shops to exist first.
            */
            CollectionPointSeeder::class,
            DriverSeeder::class,
            AssignmentSeeder::class,

            /*
            |--------------------------------------------------------------------------
            | 5. TRANSACTIONS: Carts & Orders
            |--------------------------------------------------------------------------
            | Orders require a Customer (User), a Shop, and Products to exist first.
            */
            TenantCartSeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
        ]);

        $this->command->info('🚀 All systems go: Raondi Commerce database seeded successfully!');
    }
}