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
            // 5. Create tenant-isolated carts
            TenantCartSeeder::class,
            // 6. Finally, create Orders, which depend on all of the above.
            OrderSeeder::class,
            OrderItemSeeder::class,
            // 7. Global/Theme data
            NavigationLogoHeaderSeeder::class,
            HeaderSeeder::class,
            SettingSeeder::class,
            SiteFooterSeeder::class,
            BackgroundColorSeeder::class,
            MarqueeMessageSeeder::class,
        ]);
    }
}
