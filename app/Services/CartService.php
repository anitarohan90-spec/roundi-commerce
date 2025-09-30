<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Events\CartUpdated;
use Illuminate\Database\Eloquent\Collection;

class CartService
{
    public function ensureGuestToken(): string
    {
        return Session::remember('guest_cart_token', fn() => (string) Str::uuid());
    }

    public function getActiveCart(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        return Cart::firstOrCreate(['session_id' => $this->ensureGuestToken()]);
    }

    /**
     * Add a product to the cart or increase its quantity.
     */



    public function addToCart(Product $product, int $qty = 1): void
    {
        DB::transaction(function () use ($product, $qty) {
            $cart = $this->getActiveCart();

            $item = $cart->items()->where('product_id', $product->id)->first();

            if ($item) {
                $item->increment('qty', $qty);
            } else {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'unit_price' => $product->unit_price,
                    'qty'        => $qty,
                ]);
            }
        });


    }

    public function addItem(int $productId, int $qty = 1): void
    {
        $product = Product::findOrFail($productId);
        $this->addToCart($product, $qty);
    }

    public function updateItemQuantity(int $productId, int $newQuantity): void
    {
        DB::transaction(function () use ($productId, $newQuantity) {
            $cart = $this->getActiveCart();
            $item = $cart->items()->where('product_id', $productId)->first();

            if (!$item) {
                return;
            }

            $newQuantity > 0
                ? $item->update(['qty' => $newQuantity])
                : $item->delete();
        });


    }

    public function removeFromCart(int $productId): void
    {
        DB::transaction(function () use ($productId) {
            $this->getActiveCart()
                ->items()
                ->where('product_id', $productId)
                ->delete();
        });


    }

    public function clearCart(): void
    {
        DB::transaction(function () {
            $this->getActiveCart()->items()->delete();
        });

        
    }

    public function findItem(int $productId)
    {
        return $this->getActiveCart()
            ->items()
            ->where('product_id', $productId)
            ->first();
    }

    public function getCartItems(): Collection
    {
        return $this->getActiveCart()
            ->items()
            ->with('product')
            ->get();
    }

    public function getItemById(int $itemId)
    {
        return $this->getActiveCart()
            ->items()
            ->with('product')
            ->where('id', $itemId)
            ->first();
    }

    public function getCartTotal(): float
    {
        return $this->getCartItems()
            ->sum(fn($item) => $item->unit_price * $item->qty);
    }

    public function count(): int
    {
        return $this->getActiveCart()
            ->items()
            ->sum('qty');
    }

    private function broadcastUpdate(): void
    {
        if (Auth::check()) {
            broadcast(new CartUpdated((string) Auth::id(), 'user'));
        } else {
            broadcast(new CartUpdated($this->ensureGuestToken(), 'guest'));
        }
    }
}


