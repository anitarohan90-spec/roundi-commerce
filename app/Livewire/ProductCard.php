<?php

namespace App\Livewire;

use Livewire\Component;

class ProductCard extends Component
{
    public $product;

    // public function addToCart()
    // {
    //     // Dispatch to HybridCart (it’s listening for "cart:add")
    //     $this->dispatch('cart:add', productId: $this->product->id);
    // }

    public function render()
    {

        return view('livewire.product-card');
    }
}




