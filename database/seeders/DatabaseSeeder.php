<?php

namespace Database\Seeders;

use App\Livewire\SiteFooter;
use Illuminate\Database\Seeder;
use Pest\ArchPresets\Custom;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {


        $this->call([
            // 🚨 Order matters! Superadmins, admins, drivers, customers first
            UserSeeder::class,
            // 🚨 Then shop owners (users with role = shop_owner)
            ShopOwnerSeeder::class,
            // 🚨 Finally their shops (depends on shop owners existing)
            ShopSeeder::class,
            CustomerSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
            NavigationLogoHeaderSeeder::class,
            HeaderSeeder::class,
            SettingSeeder::class,
            SiteFooterSeeder::class,
            BackgroundColorSeeder::class,
            MarqueeMessageSeeder::class,
        ]);
    }
}
