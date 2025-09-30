<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    /**
     * Get a setting for a specific shop.
     */
    public static function get(int $shopId, string $key, $default = null): mixed
    {
        $settings = Cache::remember("shop_settings_$shopId", 3600, function () use ($shopId) {
            return Setting::where('shop_id', $shopId)
                ->pluck('value', 'key')
                ->toArray();
        });

        return $settings[$key] ?? $default;
    }

    /**
     * Update a setting value.
     */
    public static function set(int $shopId, string $key, $value): void
    {
        Setting::updateOrCreate(
            ['shop_id' => $shopId, 'key' => $key],
            ['value' => $value]
        );

        Cache::forget("shop_settings_$shopId");
    }

    /**
     * Get all settings for a shop.
     */
    public static function all(int $shopId): array
    {
        return Cache::remember("shop_settings_$shopId", 3600, function () use ($shopId) {
            return Setting::where('shop_id', $shopId)
                ->pluck('value', 'key')
                ->toArray();
        });
    }
}
