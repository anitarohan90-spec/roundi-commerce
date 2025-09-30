<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteFooter;
use App\Models\Shop;

class SiteFooterSeeder extends Seeder
{
    public function run(): void
    {
        $shops = Shop::all();

        foreach ($shops as $shop) {
            SiteFooter::updateOrCreate(
                ['shop_id' => $shop->id],
                [
                    'logo'        => 'footers/ribaru-mins.svg',
                    'link'        => url('/'),
                    'footer_text' => 'Terms of Service',
                ]
            );
        }

        $this->command->info('Site footers seeded per shop.');
    }
}


// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use App\Models\SiteFooter;

// class SiteFooterSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         SiteFooter::firstOrCreate(
//             ['id' => 1], // Ensure only one footer exists
//             [
//                 'logo' => 'footers/ribaru-mins.svg', // store in storage/app/public/footers
//                 'link' => url('/'),
//                 'footer_text' => 'Terms of Service', // 💡 use nullable string for safety
//                 // 'bg_color' => '#ffffff',
//             ]
//         );
//     }
// }

