<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Shop;
use App\Models\Product;
use App\Services\CartService;
use App\Services\TenantService;

echo "=== Debug Cart Issues by Shop ===\n";

$shops = Shop::with('products')->get();

foreach ($shops as $shop) {
    echo "\n=== Testing Shop: {$shop->name} ({$shop->slug}) ===\n";
    echo "Owner: {$shop->owner->name} ({$shop->owner->email})\n";
    echo "Products: {$shop->products->count()}\n";
    
    if ($shop->products->count() > 0) {
        $product = $shop->products->first();
        echo "First product: {$product->name} (ID: {$product->id}, Price: {$product->unit_price})\n";
        echo "Product shop_id: {$product->shop_id}\n";
        
        // Test cart service with this shop
        try {
            $tenantService = new TenantService();
            $tenantService->setTenant($shop);
            
            $cartService = new CartService($tenantService);
            
            echo "Tenant set: " . ($tenantService->getTenant()?->name ?? 'NULL') . "\n";
            echo "Tenant ID: " . ($tenantService->getTenant()?->id ?? 'NULL') . "\n";
            
            // Try to get active cart
            $cart = $cartService->getActiveCart();
            echo "Active cart ID: " . $cart->id . "\n";
            echo "Cart shop_id: " . $cart->shop_id . "\n";
            
            // Try to add product
            $cartService->addToCart($product, 1);
            echo "✅ Product added to cart successfully\n";
            
            // Check cart items
            $items = $cartService->getCartItems();
            echo "Cart items count: " . $items->count() . "\n";
            
            if ($items->count() > 0) {
                $item = $items->first();
                echo "First cart item: Product ID {$item->product_id}, Qty {$item->qty}, Shop ID {$item->shop_id}\n";
                echo "Item product name: " . ($item->product?->name ?? 'NULL') . "\n";
            }
            
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
            echo "Stack: " . $e->getTraceAsString() . "\n";
        }
    } else {
        echo "❌ No products found for this shop\n";
    }
}

echo "\n=== Debug Complete ===\n";
