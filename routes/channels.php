<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Session;
use App\Models\Order;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
| These define the authorization rules for private channels.
| Cleaned up to remove duplicates and align with CartUpdated event.
|--------------------------------------------------------------------------
*/

/**
 * Authenticated User Channels
 */
Broadcast::channel('App.Models.User.{id}', fn ($user, $id) =>
    (int) $user->id === (int) $id
);

Broadcast::channel('shop.{shopId}.categories', function ($user, $shopId) {
    // Make sure the authenticated user owns the shop they're trying to listen to.
    return (int) $user->shop_id === (int) $shopId;
});

Broadcast::channel('orders.{orderId}', fn ($user, $orderId) =>
    Order::where('id', $orderId)->where('user_id', $user->id)->exists()
);

/**
 * Cart Channels
 */

// Authenticated user carts: cart.user.{userId}
Broadcast::channel('cart.user.{userId}', fn ($user, $userId) =>
    (int) $user->id === (int) $userId
);

// Guest carts: cart.guest.{token}
Broadcast::channel('cart.guest.{token}', function ($user, $token) {
    // Guests won't have a $user, so compare against session
    return Session::get('guest_cart_token') === $token;
});

/**
 * Example extra channels (customize as needed)
 */
Broadcast::channel('driver.{driverId}', fn ($user, $driverId) =>
    (int) optional($user->driver)->id === (int) $driverId
);