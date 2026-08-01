<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Shop;
use App\Services\TenantService;
use App\Services\CartService;
use Livewire\Component;
use Livewire\Attributes\Locked;
use Illuminate\Support\Facades\Log;

class ProductShow extends Component
{
    /**
     * Component Properties
     */
    public $product;
    public Shop $shop;

    #[Locked]
    public $tenantSlug;

    /**
     * Initializes the component and ensures tenant context.
     */
    public function mount($tenant, $slug, TenantService $tenantService)
    {
        // 1. Persist the tenant slug for the session and background requests
        $this->tenantSlug = $tenant;
        session(['active_tenant_slug' => $tenant]);
        
        // 2. Resolve the shop and sync with TenantService
        $this->shop = Shop::where('slug', $tenant)->firstOrFail();
        $tenantService->setTenant($this->shop);

        // 3. Scoped product lookup (ID or Slug)
        $this->product = Product::with('media')
            ->where('shop_id', $this->shop->id)
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug)
                      ->orWhere('id', $slug);
            })
            ->firstOrFail();
    }

    /**
     * Handles adding the loaded product to the cart.
     */
    public function addToCart(CartService $cartService)
    {
        // Debug: Log context before addition to trace potential "empty cart" issues
        Log::info('ProductShow::addToCart execution', [
            'shop_context' => [
                'id' => $this->shop->id,
                'name' => $this->shop->name,
                'session_slug' => session('active_tenant_slug')
            ],
            'product_details' => [
                'id' => $this->product->id,
                'name' => $this->product->name,
                'price' => $this->product->unit_price,
                'shop_id' => $this->product->shop_id
            ]
        ]);

        // Execute the logic
        $cartService->addToCart($this->product);

        // Debug: Verify the cart state after addition
        $cartItems = $cartService->getCartItems();
        Log::info('ProductShow::addToCart - after addition', [
            'cart_items_count' => $cartItems->count(),
            'cart_total' => $cartService->getCartTotal()
        ]);

        // Notify other components (like the Navbar Cart) to refresh
        $this->dispatch('cart-updated');

        session()->flash('message', 'Product added to cart!');
    }

    public function render()
    {
        return view('livewire.product-show');
    }
}