<?php

namespace App\Policies;

use App\Models\Shop;
use App\Models\User;

class ShopPolicy
{
    /**
     * View all shops (Super Admins, Admins, and Shop Owners can see lists).
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'super_admin' || $user->role === 'admin' || $user->role === 'shop_owner';
    }



    /**
     * View a specific shop.
     */
    public function view(User $user, Shop $shop): bool
    {
        return $user->role === 'super_admin'
            || $user->role === 'admin'
            || ($user->role === 'shop_owner' && $user->id === $shop->owner_id);
    }


    /**
     * Update a shop (Super Admins, Admins, or Shop Owner of that shop).
     */
    public function update(User $user, Shop $shop): bool
    {
        return $user->role === 'super_admin'
            || $user->role === 'admin'
            || $user->id === $shop->owner_id;
    }

    /**
     * Delete a shop (Super Admins only).
     */
    public function delete(User $user, Shop $shop): bool
    {
        return $user->role === 'super_admin';
    }

    /**
     * Create a shop.
     * - Super Admins can create shops.
     * - Shop Owners can create only **one shop**.
     */
    public function create(User $user): bool
    {
        if ($user->role === 'super_admin') {
            return true;
        }

        if ($user->role === 'shop_owner') {
            // allow only if they don’t already own a shop
            return $user->shops()->count() === 0;
        }

        // return true;
        return false;
    }
}
