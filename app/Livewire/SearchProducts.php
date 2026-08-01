<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Livewire\WithPagination;

class SearchProducts extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch()
    {
        // Reset pagination to the first page when the user types a new search query.
        $this->resetPage();
    }

    public function render()
    {
        // Fetch products from the database, filtering by name or description.
        // It also searches within the product's category name for a more thorough search.
        $products = Product::with(['category', 'media'])
            ->where(function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->orWhereHas('category', function($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10); // Paginate the results

        return view('livewire.search-products', [
            'products' => $products,
        ]);
    }
}

