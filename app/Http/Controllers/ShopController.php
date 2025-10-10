<?php

namespace App\Http\Controllers;

use App\Models\Shop;

class ShopController extends Controller
{
    /**
     * Display the public homepage for a specific shop.
     */
    public function show(Shop $shop)
    {
        // Pass the shop slug to the Livewire component
        return view('shop.shop-public', [
            'shop' => $shop,
        ]);
    }
}


