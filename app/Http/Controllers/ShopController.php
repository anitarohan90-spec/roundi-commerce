<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Services\TenantService;

class ShopController extends Controller
{
    /**
     * 🏪 Individual shop landing page
     */
    public function show($tenant)
    {
        // The $tenant variable will be "alices-mini-mart"
        $shop = Shop::where('slug', $tenant)->firstOrFail();
        
        // Set the tenant for the entire request
        app(TenantService::class)->setTenant($shop);

        return view('shop.show', compact('shop'));
    }
}
