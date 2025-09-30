<?php

namespace App\Helpers;

use App\Models\Shop;

class shop_settings
{
    /**
     * Resolve placeholders in shop defaults.
     */
    public static function resolve(Shop $shop): array
    {
        $defaults = config('shop.defaults');

        $slug = strtolower(str_replace(' ', '', $shop->name ?? 'shop'));
        $name = $shop->name ?? 'My Shop';

        // Replace placeholders
        return array_map(function ($value) use ($slug, $name) {
            if (is_string($value)) {
                return str_replace(
                    ['{slug}', '{shop_name}'],
                    [$slug, $name],
                    $value
                );
            }
            return $value;
        }, $defaults);
    }
}


