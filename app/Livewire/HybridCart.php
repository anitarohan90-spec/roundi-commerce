<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Illuminate\Validation\Rule;
use Livewire\Component;

class HybridCart extends Component
{
    /** UI state */
    public string $view = 'closed'; // ✨ CHANGED: Default to 'closed' instead of 'drawer'

    /** Cart state */
    public array $items = [];
    public float $subtotal = 0.0;
    public float $tax = 0.0;
    public float $total = 0.0;

    /** Guest/customer info */
    public string $name = '';
    public ?string $email = null;
    public ?string $phone = null;
    public ?string $shipping_address = null;

    /** Payment info */
    public string $payment_type = 'online';
    public ?string $method = 'mpesa';

    /** Local Livewire listeners */


    public function getListeners(): array
    {
        $listeners = $this->listeners;

        // The Echo listener is crucial for real-time updates across different browser tabs or devices
        if (Auth::check()) {
            $listeners["echo-private:cart.user." . Auth::id() . ",CartUpdated"] = 'refreshCartState';
        } else {
            $token = app(CartService::class)->ensureGuestToken();
            $listeners["echo-private:cart.guest." . $token . ",CartUpdated"] = 'refreshCartState';
        }

        return $listeners;
    }

    public function mount(): void
    {
        $this->hydrateCustomerDefaults();
        $this->refreshCartState();
    }





    /**
     * ✨ ADDED: Centralized method to refresh all cart data and totals.
     * This is the single source of truth for updating the component's state.
     */
    public function refreshCartState(): void
    {
        $cartService = app(CartService::class);
        $cartItems = $cartService->getCartItems();

        $this->items = $cartItems->map(fn($item) => [
            'id' => $item->id,
            'product_id' => $item->product_id,
            'product' => [
                'id' => $item->product->id ?? null,
                'name' => $item->product->name ?? 'Unknown',
                'image' => $item->product->image ?? '/placeholder.png',
            ],
            'qty' => (int) $item->qty,
            'unit_price' => (float) $item->unit_price,
            'line_total' => (float) ($item->unit_price * $item->qty),
        ])->toArray();

        // Calculate totals
        $this->subtotal = array_sum(array_column($this->items, 'line_total'));
        $this->tax = round($this->subtotal * 0.16, 2);
        $this->total = $this->subtotal + $this->tax;

        // ✨ ADDED: Dispatch an event for other components (like a navbar counter)
        $this->dispatch('cart-quantity-updated', count: $cartService->count());
    }

    /** Open drawer */
    #[On('cart:open')]
public function openCart(): void
{
    // Set the view to 'drawer', which matches your Blade file's @if condition
    $this->view = 'drawer';
}



    /** Close drawer */
    public function closeCart(): void
    {
        $this->view = 'closed';
    }

    /** Show Checkout View */
    public function checkout(): void
    {
        if (empty($this->items)) {
            return;
        }
        $this->view = 'checkout';
    }

    /** Add product to cart */
    #[On('cart:add')]
    public function addToCart(?int $productId = null, int $qty = 1): void
    {
        if (is_null($productId)) {
            return;
        }

        try {
            $product = Product::findOrFail($productId);
            app(CartService::class)->addToCart($product, max(1, $qty));

            $this->refreshCartState();
            $this->view = 'drawer'; // CORRECTED: This directly opens the cart drawer.

        } catch (ModelNotFoundException $e) {
            Log::warning("Tried to add a non-existent product: ID {$productId}");
        }
    }

    /** Increase item quantity */
    public function increaseQty(int $itemId): void
    {
        $cartService = app(CartService::class);
        if ($item = $cartService->getItemById($itemId)) {
            $cartService->updateItemQuantity($item->product_id, $item->qty + 1);
            $this->refreshCartState(); // ✨ CHANGED
        }
    }

    /** Decrease item quantity */
    public function decreaseQty(int $itemId): void
    {
        $cartService = app(CartService::class);
        if ($item = $cartService->getItemById($itemId)) {
            $newQty = $item->qty - 1;
            if ($newQty < 1) {
                $cartService->removeFromCart($item->product_id);
            } else {
                $cartService->updateItemQuantity($item->product_id, $newQty);
            }
            $this->refreshCartState(); // ✨ CHANGED
        }
    }

    /** Remove single item */
    public function removeItem(int $productId): void
    {
        app(CartService::class)->removeFromCart($productId);
        $this->refreshCartState(); // ✨ CHANGED
    }

    /** Clear cart */
    public function clearCart(): void
    {
        app(CartService::class)->clearCart();
        $this->refreshCartState(); // ✨ CHANGED
        $this->closeCart();        // ✨ ADDED: Also close the drawer
    }

    /** Place order & process payment */
    public function placeOrder(): void
    {
        if (empty($this->items)) {
            session()->flash('error', 'Your cart is empty.');
            return;
        }

        // The separate check for payment_type/method is now redundant because of the conditional validation rule,
        // but we'll leave it out of the new validation process as the `rules()` method handles it.
        // if ($this->payment_type === 'online' && empty($this->method)) {
        //     $this->addError('method', 'Please choose a payment method.');
        //     return;
        // }

        // Run the validation
        $validated = $this->validate();

        $checkoutData = [
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'shipping_address' => $validated['shipping_address'],
            'payment_method' => $this->payment_type === 'online' ? $this->method : 'cod',
        ];

        try {
            // ✨ CHANGED: Cleaned up the call to the service
            $result = app(CheckoutService::class)->process(Auth::user(), $checkoutData);

            // The cart is cleared by the CheckoutService, now refresh the UI state
            $this->refreshCartState();
            $this->view = 'closed'; // Close the cart UI

            if (!empty($result['payment']['redirect'])) {
                $this->redirect($result['payment']['redirect']);
            } else {
                $this->redirect(route('pages.order', $result['order']['id']));
            }
        } catch (\Throwable $e) {
            Log::error('Checkout failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            session()->flash('error', 'We had trouble processing your payment. Please try again or use another method.');
        }
    }

    /** Autofill customer details if logged in */
    protected function hydrateCustomerDefaults(): void
    {
        if ($user = Auth::user()) {
            $this->name = $user->name ?? '';
            $this->email = $user->email ?? null;
            $this->phone = $user->phone ?? null;
            $this->shipping_address = $user->address ?? null;
        }
    }

    /** Validation rules */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:25'],
            'shipping_address' => ['required', 'string', 'max:500'], // Increased max for address
            'payment_type' => ['required', Rule::in(['online', 'cod'])],
            // 'method' is required only if payment_type is 'online'
            'method' => [
                Rule::requiredIf($this->payment_type === 'online'),
                Rule::in(['mpesa', 'pesapal', null]), // Include null for when it's not required
            ],
        ];
    }

    /** Render view */
    public function render()
    {
        return view('livewire.hybrid-cart');
    }
}

// namespace App\Livewire;

// use App\Models\Product;
// use App\Services\CartService;
// use App\Services\CheckoutService;
// use Illuminate\Database\Eloquent\ModelNotFoundException;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Log;
// use Livewire\Attributes\On;
// use Illuminate\Validation\Rule;
// use Livewire\Component;

// class HybridCart extends Component
// {
//     /** UI state */
//     public string $view = 'closed'; // ✨ CHANGED: Default to 'closed' instead of 'drawer'

//     /** Cart state */
//     public array $items = [];
//     public float $subtotal = 0.0;
//     public float $tax = 0.0;
//     public float $total = 0.0;

//     /** Guest/customer info */
//     public string $name = '';
//     public ?string $email = null;
//     public ?string $phone = null;
//     public ?string $shipping_address = null;

//     /** Payment info */
//     public string $payment_type = 'online';
//     public ?string $method = 'mpesa';

//     /** Local Livewire listeners */


//     public function getListeners(): array
//     {
//         $listeners = $this->listeners;

//         // The Echo listener is crucial for real-time updates across different browser tabs or devices
//         if (Auth::check()) {
//             $listeners["echo-private:cart.user." . Auth::id() . ",CartUpdated"] = 'refreshCartState';
//         } else {
//             $token = app(CartService::class)->ensureGuestToken();
//             $listeners["echo-private:cart.guest." . $token . ",CartUpdated"] = 'refreshCartState';
//         }

//         return $listeners;
//     }

//     public function mount(): void
//     {
//         $this->hydrateCustomerDefaults();
//         $this->refreshCartState();
//     }





//     /**
//      * ✨ ADDED: Centralized method to refresh all cart data and totals.
//      * This is the single source of truth for updating the component's state.
//      */
//     public function refreshCartState(): void
//     {
//         $cartService = app(CartService::class);
//         $cartItems = $cartService->getCartItems();

//         $this->items = $cartItems->map(fn($item) => [
//             'id' => $item->id,
//             'product_id' => $item->product_id,
//             'product' => [
//                 'id' => $item->product->id ?? null,
//                 'name' => $item->product->name ?? 'Unknown',
//                 'image' => $item->product->image ?? '/placeholder.png',
//             ],
//             'qty' => (int) $item->qty,
//             'unit_price' => (float) $item->unit_price,
//             'line_total' => (float) ($item->unit_price * $item->qty),
//         ])->toArray();

//         // Calculate totals
//         $this->subtotal = array_sum(array_column($this->items, 'line_total'));
//         $this->tax = round($this->subtotal * 0.16, 2);
//         $this->total = $this->subtotal + $this->tax;

//         // ✨ ADDED: Dispatch an event for other components (like a navbar counter)
//         $this->dispatch('cart-quantity-updated', count: $cartService->count());
//     }

//     /** Open drawer */
//     #[On('cart:open')]
// public function openCart(): void
// {
//     // Set the view to 'drawer', which matches your Blade file's @if condition
//     $this->view = 'drawer';
// }



//     /** Close drawer */
//     public function closeCart(): void
//     {
//         $this->view = 'closed';
//     }

//     /** Show Checkout View */
//     public function checkout(): void
//     {
//         if (empty($this->items)) {
//             return;
//         }
//         $this->view = 'checkout';
//     }

//     /** Add product to cart */
//     #[On('cart:add')]
//     public function addToCart(?int $productId = null, int $qty = 1): void
//     {
//         if (is_null($productId)) {
//             return;
//         }

//         try {
//             $product = Product::findOrFail($productId);
//             app(CartService::class)->addToCart($product, max(1, $qty));

//             $this->refreshCartState();
//             $this->view = 'drawer'; // CORRECTED: This directly opens the cart drawer.

//         } catch (ModelNotFoundException $e) {
//             Log::warning("Tried to add a non-existent product: ID {$productId}");
//         }
//     }

//     /** Increase item quantity */
//     public function increaseQty(int $itemId): void
//     {
//         $cartService = app(CartService::class);
//         if ($item = $cartService->getItemById($itemId)) {
//             $cartService->updateItemQuantity($item->product_id, $item->qty + 1);
//             $this->refreshCartState(); // ✨ CHANGED
//         }
//     }

//     /** Decrease item quantity */
//     public function decreaseQty(int $itemId): void
//     {
//         $cartService = app(CartService::class);
//         if ($item = $cartService->getItemById($itemId)) {
//             $newQty = $item->qty - 1;
//             if ($newQty < 1) {
//                 $cartService->removeFromCart($item->product_id);
//             } else {
//                 $cartService->updateItemQuantity($item->product_id, $newQty);
//             }
//             $this->refreshCartState(); // ✨ CHANGED
//         }
//     }

//     /** Remove single item */
//     public function removeItem(int $productId): void
//     {
//         app(CartService::class)->removeFromCart($productId);
//         $this->refreshCartState(); // ✨ CHANGED
//     }

//     /** Clear cart */
//     public function clearCart(): void
//     {
//         app(CartService::class)->clearCart();
//         $this->refreshCartState(); // ✨ CHANGED
//         $this->closeCart();        // ✨ ADDED: Also close the drawer
//     }

//     /** Place order & process payment */
//     public function placeOrder(): void
//     {
//         if (empty($this->items)) {
//             session()->flash('error', 'Your cart is empty.');
//             return;
//         }

//         if ($this->payment_type === 'online' && empty($this->method)) {
//             $this->addError('method', 'Please choose a payment method.');
//             return;
//         }

//         $validated = $this->validate();

//         $checkoutData = [
//             'name' => $validated['name'],
//             'phone' => $validated['phone'],
//             'email' => $validated['email'],
//             'shipping_address' => $validated['shipping_address'],
//             'payment_method' => $this->payment_type === 'online' ? $this->method : 'cod',
//         ];

//         try {
//             // ✨ CHANGED: Cleaned up the call to the service
//             $result = app(CheckoutService::class)->process(Auth::user(), $checkoutData);

//             // The cart is cleared by the CheckoutService, now refresh the UI state
//             $this->refreshCartState();
//             $this->view = 'closed'; // Close the cart UI

//             if (!empty($result['payment']['redirect'])) {
//                 $this->redirect($result['payment']['redirect']);
//             } else {
//                 $this->redirect(route('pages.order', $result['order']['id']));
//             }
//         } catch (\Throwable $e) {
//             Log::error('Checkout failed', [
//                 'error' => $e->getMessage(),
//                 'trace' => $e->getTraceAsString(),
//             ]);
//             session()->flash('error', 'We had trouble processing your payment. Please try again or use another method.');
//         }
//     }

//     /** Autofill customer details if logged in */
//     protected function hydrateCustomerDefaults(): void
//     {
//         if ($user = Auth::user()) {
//             $this->name = $user->name ?? '';
//             $this->email = $user->email ?? null;
//             $this->phone = $user->phone ?? null;
//             $this->shipping_address = $user->address ?? null;
//         }
//     }

//     /** Validation rules */
//     protected function rules(): array
//     {
//         return [
//             'name' => ['required', 'string', 'max:255'],
//             'email' => ['required', 'email', 'max:255'],
//             'phone' => ['required', 'string', 'max:25'],
//             'shipping_address' => ['required', 'string', 'max:255'],
//             'payment_type' => ['required', Rule::in(['online', 'cod'])],
//             'method' => ['nullable', Rule::in(['mpesa', 'pesapal'])],
//         ];
//     }

//     /** Render view */
//     public function render()
//     {
//         return view('livewire.hybrid-cart');
//     }
// }
