<?php

namespace Database\Seeders;

use App\Models\MarqueeMessage;
use App\Models\Shop;
use Illuminate\Database\Seeder;

class MarqueeMessageSeeder extends Seeder
{

// MarqueeMessageSeeder.php
public function run(): void
{
    $messages = [
        ['text' => '🌟 Great Offer! Discount in place now', 'color' => 'text-green-700'],
        ['text' => '🛒 Purchase two & get 10% OFF', 'color' => 'text-gray-800'],
        ['text' => '⚡ Limited Time Offer!', 'color' => 'text-yellow-500'],
        ['text' => '🎉 Buy 2, Save 10% Today', 'color' => 'text-gray-800'],
    ];

    Shop::all()->each(function ($shop) use ($messages) {
        foreach ($messages as $msg) {
            MarqueeMessage::updateOrCreate(
                [
                    'shop_id' => $shop->id, 
                    'text'    => $msg['text']
                ],
                ['color' => $msg['color']]
            );
        }
    });
    $this->command->info('✅ Marquee messages synced.');
}
    // public function run(): void
    // {
    //     $messages = [
    //         ['text' => '🌟 Great Offer! Discount in place now', 'color' => 'text-green-700'],
    //         ['text' => '🛒 Purchase two & get 10% OFF', 'color' => 'text-gray-800'],
    //         ['text' => '⚡ Limited Time Offer!', 'color' => 'text-yellow-500'],
    //         ['text' => '🎉 Buy 2, Save 10% Today', 'color' => 'text-gray-800'],
    //     ];

    //     $shops = Shop::all();

    //     foreach ($shops as $shop) {
    //         // 🔄 Reset messages for this shop
    //         MarqueeMessage::where('shop_id', $shop->id)->delete();

    //         foreach ($messages as $msg) {
    //             MarqueeMessage::create([
    //                 'text'    => $msg['text'],
    //                 'color'   => $msg['color'],
    //                 'shop_id' => $shop->id,
    //             ]);
    //         }
    //     }

    //     $this->command->info('Seeded fresh marquee messages per shop.');
    // }
}
