<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Services\TenantService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Events\CartUpdated;
use Illuminate\Database\Eloquent\Collection;

class CartService
{
    protected TenantService $tenantService;
    protected ?Cart $cachedCart = null;

    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
    }

    /**
     * Ensures a stable guest token stored in the session.
     */
    public function ensureGuestToken(): string
    {
        return Session::remember('guest_cart_token', fn() => (string) Str::uuid());
    }

    /**
     * Retrieves the active cart for the current user/guest and tenant.
     */
    public function getActiveCart(): Cart
    {
        if ($this->cachedCart) return $this->cachedCart;

        $tenantId = $this->tenantService->getTenantId();

        if (!$tenantId) {
            Log::error('CartService: Tenant resolution failed.');
            throw new \Exception('No active tenant found. Cannot access cart.');
        }

        $attributes = Auth::check()
            ? ['user_id' => Auth::id(), 'shop_id' => $tenantId]
            : ['session_id' => $this->ensureGuestToken(), 'shop_id' => $tenantId];

        return $this->cachedCart = $this->getOrCreateCart($attributes);
    }

    protected function getOrCreateCart(array $attributes): Cart
    {
        // 1. Request-level cache check
        if ($this->cachedCart) {
            return $this->cachedCart;
        }

        return $this->cachedCart = DB::transaction(function () use ($attributes) {
            try {
                // 2. Attempt to find or create in one go
                // Note: This requires a UNIQUE index on [shop_id, session_id] 
                // and [shop_id, user_id] in your migration.
                return Cart::firstOrCreate(
                    ['shop_id' => $attributes['shop_id']] +
                        (isset($attributes['user_id'])
                            ? ['user_id' => $attributes['user_id']]
                            : ['session_id' => $attributes['session_id']]),
                    $attributes
                );
            } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
                // 3. Fallback for the millisecond race condition
                return Cart::where('shop_id', $attributes['shop_id'])
                    ->when(
                        isset($attributes['user_id']),
                        fn($q) => $q->where('user_id', $attributes['user_id']),
                        fn($q) => $q->where('session_id', $attributes['session_id'])
                    )->firstOrFail();
            }
        });
    }

    /**
     * Main method to add items. Handles type-casting and broadcasts updates.
     */
    public function addToCart(Product $product, int $qty = 1): void
    {
        DB::transaction(function () use ($product, $qty) {
            $cart = $this->getActiveCart();
            $currentTenantId = $this->tenantService->getTenantId();

            // FIX: Loose comparison to handle String vs Int IDs
            if ((int) $product->shop_id !== (int) $currentTenantId) {
                Log::error('Tenant Mismatch:', [
                    'product_shop' => $product->shop_id,
                    'active_tenant' => $currentTenantId
                ]);
                throw new \Exception('This product does not belong to the current shop.');
            }

            $item = $cart->items()->where('product_id', $product->id)->first();

            if ($item) {
                $item->increment('qty', $qty);
            } else {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'shop_id'    => $currentTenantId,
                    'unit_price' => $product->unit_price,
                    'qty'        => (float) $qty,
                ]);
            }
        });

        // ✨ CRITICAL: Trigger the broadcast AFTER the transaction commits
        $this->broadcastUpdate();
    }

    public function updateItemQuantity(int $productId, int $newQuantity): void
    {
        DB::transaction(function () use ($productId, $newQuantity) {
            $cart = $this->getActiveCart();
            $item = $cart->items()->where('product_id', $productId)->first();

            if ($item) {
                $newQuantity > 0 ? $item->update(['qty' => $newQuantity]) : $item->delete();
            }
        });

        $this->broadcastUpdate();
    }

    public function removeFromCart(int $productId): void
    {
        DB::transaction(function () use ($productId) {
            $this->getActiveCart()->items()->where('product_id', $productId)->delete();
        });

        $this->broadcastUpdate();
    }

    public function clearCart(): void
    {
        DB::transaction(function () {
            $this->getActiveCart()->items()->delete();
        });

        $this->broadcastUpdate();
    }

    public function getCartItems(): Collection
    {
        try {
            return $this->getActiveCart()->items()->with('product')->get();
        } catch (\Exception $e) {
            Log::error('CartService::getCartItems: ' . $e->getMessage());
            return collect();
        }
    }

    public function count(): int
    {
        // Using sum('qty') ensures decimal quantities (like 1.5kg) are handled correctly
        return (int) $this->getActiveCart()->items()->sum('qty');
    }

    /**
     * Calculate total cart value
     */
    public function getCartTotal(): float
    {
        return $this->getCartItems()
            ->sum(fn($item) => $item->unit_price * $item->qty);
    }

    /**
     * Triggers Pusher/Echo events to sync UI across tabs/components.
     */
    private function broadcastUpdate(): void
    {
        try {
            if (Auth::check()) {
                broadcast(new CartUpdated((string) Auth::id(), 'user'))->toOthers();
            } else {
                broadcast(new CartUpdated($this->ensureGuestToken(), 'guest'))->toOthers();
            }
        } catch (\Exception $e) {
            Log::warning('Broadcast failed: ' . $e->getMessage());
        }
    }
}
