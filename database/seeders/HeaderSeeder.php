<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Header;
use App\Models\Shop;

class HeaderSeeder extends Seeder
{
    public function run(): void
    {
        $shops = Shop::all();

        foreach ($shops as $shop) {
            Header::updateOrCreate(
                ['shop_id' => $shop->id],
                [
                    'shop_name'    => $shop->name,
                    'status_text'  => 'Open all day',
                    'contact_title'=> 'Contacts',
                    'description'  => 'We are open every day for your shopping needs.',
                    'phone'        => '+254700000000',
                    'website'      => 'ribaru.com',
                    'instagram'    => '@kush_instagram.com',
                    'address'      => '123 Nairobi Street, Kenya',
                ]
            );
        }

        $this->command->info('Headers seeded per shop.');
    }
}


// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use App\Models\Header;

// class HeaderSeeder extends Seeder
// {
//     public function run(): void
//     {
//         Header::updateOrCreate(
//             ['shop_name' => 'Kenya Best Store'], // search by unique column
//             [
//                 'status_text' => 'Open all day',
//                 'contact_title' => 'Contacts',
//                 'description' => 'We are open every day for your shopping needs.',
//                 'phone'       => '+254700000000',
//                 'website'     => 'ribaru.com',
//                 'instagram'   => '@kush_instagram.com',
//                 'address'     => '123 Nairobi Street, Kenya',
//             ]
//         );

//         // Header::updateOrCreate(
//         //     ['shop_name' => 'Downtown Branch'], // search by unique column
//         //     [
//         //         'status_text' => 'Closed',
//         //         'description' => 'Our downtown branch is currently closed.',
//         //         'phone'       => '+254711111111',
//         //         'website'     => 'ribaru.com',
//         //         'instagram'   => 'kush_downtown',
//         //         'address'     => '456 Downtown Road, Kenya',
//         //     ]
//         // );
//     }
// }
