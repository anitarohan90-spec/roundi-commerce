<?php

namespace App\Policies;

use App\Models\Shop;
use App\Models\User;

class ShopPolicy
{
    /**
     * God Mode: Super Admins can do anything.
     * This runs before any other check.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->role === 'super_admin') {
            return true;
        }

        return null; // Fall through to specific methods
    }

    /**
     * View all shops (Super Admins, Admins, and Shop Owners can see lists).
     */
    public function viewAny(User $user): bool
    {
        // Admins can see the list of all shops. 
        // Shop owners can see the index (but we will scope the query in the Controller).
        return $user->role === 'admin' || $user->role === 'shop_owner';
    }

    /**
     * View a specific shop.
     */
    public function view(User $user, Shop $shop): bool
    {
        return $user->role === 'admin' || $user->id === $shop->owner_id;
    }

    /**
     * Update a shop (Super Admins, Admins, or Shop Owner of that shop).
     */
    public function update(User $user, Shop $shop): bool
    {
        return $user->role === 'admin' || $user->id === $shop->owner_id;
    }

    /**
     * Delete a shop (Super Admins only).
     */
    public function delete(User $user, Shop $shop): bool
    {
        // Only Super Admin can delete (handled by 'before'), 
        // so we return false for everyone else.
        return false; 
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
            // ✅ Fix: Use relationship name you defined in your model/seeder
            // This prevents a shop owner from creating a second shop.
            return !$user->ownedShop()->exists();
        }

        return $user->role === 'admin';
    }
}
