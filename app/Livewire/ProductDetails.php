<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked; // Added for security and performance

class ProductDetails extends Component
{
    // Rename to a non-modal name and accept a Product model
    public Product $product; // Expects the product to be passed from the route or parent component
    public int $qty = 1;
    public bool $showSuccess = false;

    // We can remove the unused $open, $selectedProduct, and $show properties.

    /** Services */
    // Removed injection in boot and moved it to the method if needed, or use app() for simplicity
    protected CartService $cartService;

    // Removed the unused 'showProduct' listener

    // Inject services (optional, but good practice)
    public function boot(CartService $cartService): void
    {
        $this->cartService = $cartService;
    }

    /**
     * Initializes the component state.
     * We don't need a custom open() method, the component is just mounted on the page.
     * Use a lifecycle hook or the mount method to set the initial product.
     * The product will typically be passed via a route parameter or from the parent Blade file.
     *
     * @param Product $product The product model passed to the component
     */
    public function mount(Product $product): void
    {
        $this->product = $product;
        // Optionally reset success message if component is navigated to
        $this->showSuccess = false;
        $this->qty = 1;
    }

    // Removed openModal and closeModal

    public function incrementQty(): void
    {
        $this->qty++;
        $this->showSuccess = false; // Reset success message on quantity change
    }

    public function decrementQty(): void
    {
        if ($this->qty > 1) {
            $this->qty--;
            $this->showSuccess = false; // Reset success message on quantity change
        }
    }

    /**
     * Confirmation logic for adding to cart (cart logic remains the same)
     */
    public function confirmAddToCart(): void
    {
        // Use the product property directly
        if (!$this->product) {
            session()->flash('error', 'Product not available.');
            return;
        }

        // The key cart logic remains the same: dispatch the event for the cart component
        $this->dispatch('cart:add', productId: $this->product->id, qty: $this->qty);

        $this->showSuccess = true;

        // No need to dispatch 'modal-closed' as we are not using a modal.
    }

    /**
     * Render view.
     */
    public function render()
    {
        // Renamed to match the new component name
        return view('livewire.product-details');
    }
}
