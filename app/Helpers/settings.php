<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (! function_exists('setting')) {
    /**
     * Get a setting value with fallbacks: DB -> config/services_fallback -> env()
     */
    function setting(string $key, $default = null)
    {
        // 1. Cache settings for better performance
        $settings = Cache::rememberForever('app_settings', function () {
            return Setting::all()->pluck('value', 'key')->toArray();
        });

        // 2. DB value exists
        if (array_key_exists($key, $settings) && ! empty($settings[$key])) {
            return $settings[$key];
        }

        // 3. Config/services_fallback.php
        $fallbacks = config('services_fallback');

        foreach ($fallbacks as $group => $fields) {
            if (array_key_exists($key, $fields)) {
                return $fields[$key];
            }
        }

        // 4. Last fallback: direct env() if not in config
        return env(strtoupper($key), $default);
    }
}
