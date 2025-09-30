<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class ProductShow extends Component
{
     public $product;

    public function mount($slug)
    {
        $this->product = Product::where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

    }

    public function render()
    {
        return view('livewire.product-show');
    }
}

