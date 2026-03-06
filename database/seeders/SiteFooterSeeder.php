<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteFooter;
use App\Models\Shop;

class SiteFooterSeeder extends Seeder
{

// SiteFooterSeeder.php
public function run(): void
{
    Shop::all()->each(function ($shop) {
        SiteFooter::updateOrCreate(
            ['shop_id' => $shop->id],
            [
                'logo'        => 'footers/ribaru-mins.svg',
                'link'        => url('/'),
                'footer_text' => 'Terms of Service',
            ]
        );
    });
}
    // public function run(): void
    // {
    //     $shops = Shop::all();

    //     foreach ($shops as $shop) {
    //         SiteFooter::updateOrCreate(
    //             ['shop_id' => $shop->id],
    //             [
    //                 'logo'        => 'footers/ribaru-mins.svg',
    //                 'link'        => url('/'),
    //                 'footer_text' => 'Terms of Service',
    //             ]
    //         );
    //     }

    //     $this->command->info('Site footers seeded per shop.');
    // }
}


