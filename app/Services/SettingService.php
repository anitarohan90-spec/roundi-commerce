<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    /**
     * Get a specific setting for a shop.
     */
    public static function get(int $shopId, string $key, $default = null): mixed
    {
        $settings = self::cached($shopId);
        return $settings[$key] ?? $default;
    }

    /**
     * Set or update a setting for a shop.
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
        return self::cached($shopId);
    }

    /**
     * Internal helper to cache settings.
     */
    protected static function cached(int $shopId): array
    {
        return Cache::remember("shop_settings_$shopId", 3600, function () use ($shopId) {
            return Setting::where('shop_id', $shopId)
                ->pluck('value', 'key')
                ->toArray();
        });
    }
}
