<?php




namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Shop;

class ProductCard extends Component
{
    public Product $product;
    public Shop $shop;

    public function render()
    {
        return view('livewire.product-card');
    }
}


