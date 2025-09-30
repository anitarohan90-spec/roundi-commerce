<?php

namespace Database\Seeders;

use App\Models\BackgroundColor;
use App\Models\Shop;
use Illuminate\Database\Seeder;

class BackgroundColorSeeder extends Seeder
{
    public function run(): void
    {
        $shops = Shop::all();

        foreach ($shops as $shop) {
            BackgroundColor::updateOrCreate(
                ['shop_id' => $shop->id],
                [
                    'bg_color'  => '#fff',
                    'bg_color1' => '#fff',
                    'bg_color2' => '#fff',
                    'bg_color3' => '#fff',
                    'bg_color4' => '#EDF2FB',
                ]
            );
        }

        $this->command->info('Background colors seeded per shop.');
    }
}


// namespace Database\Seeders;

// use App\Models\BackgroundColor;
// use Illuminate\Database\Seeder;

// class BackgroundColorSeeder extends Seeder
// {
//     public function run(): void
//     {
//         BackgroundColor::updateOrCreate(
//             ['id' => 1], // prevent duplicates by targeting one row
//             [
//                 'bg_color'  => '#fff',
//                 'bg_color1' => '#fff',
//                 'bg_color2' => '#fff',
//                 'bg_color3' => '#fff'   ,
//                 'bg_color4' => '#EDF2FB',
//             ]
//         );
//     }
// }
