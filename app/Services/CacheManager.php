<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class CacheManager
{
    /**
     * Clear and rebuild application caches.
     */
    public static function refreshAll(): void
    {
        // Clear everything
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        Artisan::call('event:clear');
        Artisan::call('optimize:clear');

        // Rebuild fresh caches
        Artisan::call('config:cache');
        Artisan::call('route:cache');
        Artisan::call('view:cache');
        Artisan::call('event:cache');
    }

    /**
     * Forget and refresh only theme-related caches.
     */
    public static function refreshTheme(): void
    {
        Cache::forget('background_theme');
        Cache::forget('header_theme');
        Cache::forget('footer_theme');
    }

    /**
     * Forget and refresh only categories.
     */
    public static function refreshCategories(): void
    {
        Cache::forget('categories');
    }

    /**
     * Forget and refresh only marquee messages.
     */
    public static function refreshMarquee(): void
    {
        Cache::forget('marquee_messages');
    }
}
