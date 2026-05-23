<?php

namespace Database\Seeders;

use App\Models\NavigationLogoHeader;
use App\Models\Shop;
use Illuminate\Database\Seeder;

class NavigationLogoHeaderSeeder extends Seeder
{
    public function run(): void
    {
        Shop::all()->each(function ($shop) {
            $header = NavigationLogoHeader::updateOrCreate(
                ['shop_id' => $shop->id],
                [
                    'logo' => 'logos/logo.png',
                    'link' => url('/'),
                ]
            );

            // Seed default media collection images safely
            if (!$header->hasMedia('logos')) {
                $localPath = public_path('logos/logo.png');
                if (file_exists($localPath)) {
                    $header->addMedia($localPath)->preservingOriginal()->toMediaCollection('logos');
                }
            }
        });

        $this->command->info('✅ Navigation logos seeded and mapped via Spatie Media Library.');
    }
}


// namespace Database\Seeders;

// use App\Models\NavigationLogoHeader;
// use App\Models\Shop;
// use Illuminate\Database\Seeder;

// class NavigationLogoHeaderSeeder extends Seeder
// {
//     // public function run(): void
//     // {
//     //     $shops = Shop::all();

//     //     foreach ($shops as $shop) {
//     //         NavigationLogoHeader::updateOrCreate(
//     //             ['shop_id' => $shop->id],
//     //             [
//     //                 'logo' => 'logos/logo.png',
//     //                 'link' => url('/'),
//     //             ]
//     //         );
//     //     }

//     //     $this->command->info('Navigation logos seeded per shop.');
//     // }


//     // NavigationLogoHeaderSeeder.php
// public function run(): void
// {
//     Shop::all()->each(function ($shop) {
//         NavigationLogoHeader::updateOrCreate(
//             ['shop_id' => $shop->id],
//             [
//                 'logo' => 'logos/logo.png',
//                 'link' => url('/'),
//             ]
//         );
//     });
// }
// }


