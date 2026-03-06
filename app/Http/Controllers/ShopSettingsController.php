<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class ShopSettingsController extends Controller
{
    public function edit(Shop $shop)
    {
        // ✅ The Policy we wrote handles the security check
        $this->authorize('update', $shop);

        // Load relationships so the view has the colors and header data
        $shop->load(['backgroundColor', 'header']);

        return view('shop.settings', compact('shop'));
    }

    public function update(Request $request, Shop $shop)
    {
        $this->authorize('update', $shop);

        // Validate the incoming hex codes and text
        $validated = $request->validate([
            'bg_color' => 'required|string|max:7',
            'shop_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Update the BackgroundColor related model
        $shop->backgroundColor()->update([
            'bg_color' => $validated['bg_color'],
        ]);

        // Update the Header related model
        $shop->header()->update([
            'shop_name' => $validated['shop_name'],
            'description' => $validated['description'],
        ]);

        return back()->with('success', 'Shop settings updated successfully!');
    }
}