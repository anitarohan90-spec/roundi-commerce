<?php

if (! function_exists('catalog_categories')) {
    function catalog_categories(): array
    {
        return config('starter-kit.categories', []);
    }
}

if (! function_exists('catalog_products')) {
    function catalog_products(string $category = null): array
    {
        $products = config('starter-kit.products', []);

        if ($category) {
            return $products[$category] ?? [];
        }

        return $products;
    }
}

if (! function_exists('catalog_random_product')) {
    function catalog_random_product(string $category = null): ?array
    {
        $products = catalog_products($category);
        return $products ? $products[array_rand($products)] : null;
    }
}

