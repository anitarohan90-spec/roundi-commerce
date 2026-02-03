<?php

// namespace App\Livewire;

// use Livewire\Component;
// use App\Models\Product;

// class ProductCard extends Component
// {
//     public $products;

//     public function mount()
//     {
//         // Group products by category and take the last 4 updated ones from each
//         $this->products = Product::query()
//             ->with('category') // optional if you want category data
//             ->orderBy('updated_at', 'desc')
//             ->get()
//             ->groupBy('category_id')
//             ->map(function ($group) {
//                 return $group->take(4);
//             });
//     }

//     public function render()
//     {
//         return view('livewire.product-card', [
//             'productsByCategory' => $this->products,
//         ]);
//     }
// }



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


