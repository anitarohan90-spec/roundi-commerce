<?php
// namespace App\Livewire;

// use App\Models\Product;
// use Illuminate\Support\Collection;
// use Livewire\Attributes\On; // 👈 Import the On attribute
// use Livewire\Component;

// class FeaturedProducts extends Component
// {
//     public Collection $products;

//     public function mount()
//     {
//         $this->loadFeaturedProducts();
//     }

//     // 👇 This attribute tells Livewire to listen for the event
//     #[On('echo:featured-products,FeaturedProductsUpdated')]
//     public function loadFeaturedProducts()
//     {
//         // Query for featured products and get the 4 latest ones.
//         // The `latest()` method already sorts by `created_at` in descending order.
//         $this->products = Product::where('is_featured', true)
//             ->latest()
//             ->take(3) // Changed back to 4 as per original request
//             ->get();
//     }


//     // Note: The addToCart logic should be in a separate component or a parent
//     // to keep this component focused on displaying featured products.

//     public function render()
//     {
//         // livewire.
//         return view('partials.featured-products', [
//             'products' => $this->products
//         ]);
//     }
// }
