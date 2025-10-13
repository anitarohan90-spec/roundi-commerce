<?php
namespace App\Http\Controllers;

use App\Models\Shop;

class ShopController extends Controller
{
    /**
     * 🌐 Global landing page (no specific shop)
     */
    public function landing()
    {
        // No shop passed — Livewire HomePage will use global theme
        return view('pages.home', [
            'shop' => null,
        ]);
    }

    /**
     * 🏪 Individual shop landing page
     */
    public function show(Shop $shop)
    {
        if (! $shop->is_active) {
            abort(404, 'This shop is not currently available.');
        }

        return view('pages.home', [
            'shop' => $shop,
        ]);
    }
}


// namespace App\Http\Controllers;

// use App\Models\Shop;
// use Illuminate\Http\Request;

// class ShopController extends Controller
// {
//     public function show(Shop $shop)
//     {
//         if (! $shop->is_active) {
//             abort(404, 'This shop is not currently available.');
//         }

//         // ✅ Instead of 'shop.show', render your main home view
//         // and pass the shop data to it.
//         return view('pages.home', [
//             'shop' => $shop,
//         ]);
//     }
// }
