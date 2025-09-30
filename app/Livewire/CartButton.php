<?php
// app/Livewire/CartButton.php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\On; // <-- Important!
use Livewire\Component;

class CartButton extends Component
{
    public int $count = 0;

    public function mount(CartService $cartService): void
    {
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
