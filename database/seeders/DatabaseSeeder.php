<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// Removed unused 'Pest\ArchPresets\Custom' import for a cleaner file
// Removed unused 'App\Livewire\SiteFooter' import

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([

            // 1. Create Admins and basic Users first.
            UserSeeder::class,

            // 2. Create the Shop Owners.
            ShopOwnerSeeder::class,

            // 3. Create the Shops and assign the owners from the step above.
            ShopSeeder::class,

            // 4. Create shop-specific data like categories and products.
            CustomerSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,

            // 5. Finally, create Orders, which depend on all of the above.
            OrderSeeder::class,

            // // 1. Core Users (Superadmins, admins, drivers)
            // UserSeeder::class,

            // // 2. Shop Owners (Users with role = shop_owner)
            // ShopOwnerSeeder::class,            
            // // 🚨 FIX START: ShopSeeder MUST run before CustomerSeeder!

            // // 3. Shops (Depends on shop owners existing)
            // ShopSeeder::class,

            // // 4. Customers (Now depends on a shop existing)
            // CustomerSeeder::class,
            // // 🚨 FIX END

            // // 5. Shop-dependent data
            // CategorySeeder::class,
            // ProductSeeder::class,
            // OrderSeeder::class,
            OrderItemSeeder::class,
            
            // 6. Global/Theme data
            NavigationLogoHeaderSeeder::class,
            HeaderSeeder::class,
            SettingSeeder::class,
            SiteFooterSeeder::class,
            BackgroundColorSeeder::class,
            MarqueeMessageSeeder::class,
        ]);
    }
}