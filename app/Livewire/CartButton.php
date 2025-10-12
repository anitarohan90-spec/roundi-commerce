<?php
// app/Livewire/CartButton.php

namespace App\Livewire;

use App\Models\Shop;
use App\Services\CartService;
use Livewire\Attributes\On; // <-- Important!
use Livewire\Component;

class CartButton extends Component
{

    public int $count = 0;

    /**
     * This public property will be populated by the `:shop` parameter
     * from the Blade view.
     */
    public Shop $shop;



    public function mount(CartService $cartService, Shop $shop): void
    {
         $this->shop = $shop;
        $this->count = $cartService->count();
    }

    // Listen for the EXACT event name dispatched from HybridCart
    #[On('cart-quantity-updated')]
    public function updateCartCount(int $count): void
    {
        $this->count = $count;
    }

    public function render()
    {
        return view('livewire.cart-button');
    }
}
