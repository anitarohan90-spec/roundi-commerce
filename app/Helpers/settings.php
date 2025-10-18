<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (! function_exists('setting')) {
    /**
     * Get a setting value for a specific shop.
     *
     * @param string $key
     * @param \App\Models\Shop $shop The shop to get settings for.
     * @param mixed $default
     * @return mixed
     */
    function shop_setting(string $key, \App\Models\Shop $shop, $default = null)
    {
        // 1. Cache settings *per shop*
        $settings = Cache::rememberForever('shop_settings_' . $shop->id, function () use ($shop) {
            // 2. ONLY get settings for THIS shop
            return $shop->settings()->pluck('value', 'key')->toArray();
        });

        // 3. DB value exists for this shop
        if (array_key_exists($key, $settings) && !empty($settings[$key])) {
            return $settings[$key];
        }

        // 4. Fallback to config (this is fine)
        $fallback = config('services_fallback.defaults.' . $key); // Simplified fallback

        if ($fallback) {
            // Replace placeholders
            $fallback = str_replace('{shop_name}', $shop->name, $fallback);
            $fallback = str_replace('{slug}', $shop->slug, $fallback);
            return $fallback;
        }

        // 5. Last fallback
        return $default;
    }
}
