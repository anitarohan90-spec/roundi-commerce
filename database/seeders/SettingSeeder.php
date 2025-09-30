<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\Shop;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $shops = Shop::all();

        if ($shops->isEmpty()) {
            $this->command->warn('⚠️ No shops found. Please seed shops first.');
            return;
        }

        $defaults = config('shop-settings.defaults');

        foreach ($shops as $shop) {
            foreach ($defaults as $key => $value) {
                $resolvedValue = $value instanceof \Closure ? $value($shop) : $value;

                Setting::updateOrCreate(
                    ['shop_id' => $shop->id, 'key' => $key],
                    ['value' => $resolvedValue]
                );
            }
        }

        $this->command->info('✅ Settings seeded successfully for all shops.');
    }
}
