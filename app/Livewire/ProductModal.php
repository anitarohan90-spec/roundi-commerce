<?php



namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\On;

class ProductModal extends Component
{
    /** UI state */
    public bool $show = false;
    public bool $open = false;
    public ?Product $product = null;
    public int $qty = 1;
    public ?Product $selectedProduct = null;
    public bool $showSuccess = false;

    // 👈 used in Blade

    /** Services */
    protected CartService $cartService;

    /** Listeners */
    protected $listeners = ['showProduct' => 'open'];

    /**
     * Inject services.
     */
    public function boot(CartService $cartService): void
    {
        $this->cartService = $cartService;
    }





    public function open(Product $product)
    {
        $this->selectedProduct = $product;
        $this->showSuccess = false;
    }


    #[On('open-product-modal')]
    public function openModal(int $productId): void
    {
        $this->selectedProduct = Product::findOrFail($productId);
        $this->qty = 1;
        $this->showSuccess = false;
        $this->show = true;
    }

    public function closeModal(): void
    {
        $this->show = false;
        $this->selectedProduct = null;
        $this->showSuccess = false;
        $this->qty = 1;
    }

    public function incrementQty(): void
    {
        $this->qty++;
    }

    public function decrementQty(): void
    {
        if ($this->qty > 1) {
            $this->qty--;
        }
    }



    public function confirmAddToCart(): void
    {
        if (!$this->selectedProduct) {
            session()->flash('error', 'No product selected.');
            return;
        }

        $this->dispatch('cart:add', productId: $this->selectedProduct->id, qty: $this->qty);

        $this->showSuccess = true;

        // Fire browser event for JS listener
        $this->dispatch('modal-closed');
    }


    /**
     * Render modal view.
     */
    public function render()
    {
        return view('livewire.product-modal');
    }
}
