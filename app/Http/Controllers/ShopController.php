<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function show(Shop $shop)
    {
        if (! $shop->is_active) {
            abort(404, 'This shop is not currently available.');
        }

        // ✅ Instead of 'shop.show', render your main home view
        // and pass the shop data to it.
        return view('pages.home', [
            'shop' => $shop,
        ]);
    }
}
