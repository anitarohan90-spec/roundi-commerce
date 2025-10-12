<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Shop;

class ProductShow extends Component
{
     public $product;

    /**
     * This public property will be populated by the `:shop` parameter
     * from the Blade view.
     */
    public Shop $shop;

    /**
     * The mount method receives the parameters when the component is initialized.
     */
    public function mount(Shop $shop, $slug)
    {
        $this->shop = $shop;
        $this->product = Product::where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

    }

    public function render()
    {
        return view('livewire.product-show');
    }
}

