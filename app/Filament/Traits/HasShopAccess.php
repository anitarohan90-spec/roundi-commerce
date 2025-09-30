<?php

namespace App\Filament\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

trait HasShopAccess
{
    /**
     * Cache for schema lookups.
     */
    protected static array $shopColumnCache = [];

    /**
     * Check if a model has a shop_id column safely.
     */
    protected static function hasShopColumn($model): bool
    {
        $table = $model->getTable();

        if (! array_key_exists($table, self::$shopColumnCache)) {
            try {
                self::$shopColumnCache[$table] = Schema::hasColumn($table, 'shop_id');
            } catch (\Throwable $e) {
                self::$shopColumnCache[$table] = false;
            }
        }

        return self::$shopColumnCache[$table];
    }

    /**
     * Restrict queries based on user role + shop_id.
     */
    public static function filterQuery(Builder $query): Builder
    {
        $user = Auth::user();

        if (! $user) {
            return $query->whereRaw('1 = 0'); // guests → block
        }

        // Admins & Super Admins → unrestricted
        if (in_array($user->role, ['admin', 'super_admin'])) {
            return $query;
        }

        // Shop Owners → restrict by shop_id if available
        if ($user->role === 'shop_owner' && $user->shop) {
            $model = $query->getModel();

            if (self::hasShopColumn($model)) {
                return $query->where('shop_id', $user->shop->id);
            }

            return $query->whereRaw('1 = 0'); // no shop_id column → block
        }

        return $query->whereRaw('1 = 0'); // others → block
    }


    

    

    // /**
    //  * Ensure shop_id is automatically attached on save for shop owners.
    //  */
    // public static function attachShopId(array $data): array
    // {
    //     $user = Auth::user();

    //     if (
    //         $user &&
    //         $user->role === 'shop_owner' &&
    //         $user->shop &&
    //         self::hasShopColumn(new static)
    //     ) {
    //         $data['shop_id'] = $user->shop->id;
    //     }

    //     return $data;
    // }
}






// namespace App\Filament\Traits;

// use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Schema;

// trait HasShopAccess
// {
//     protected static array $shopColumnCache = [];

//     protected static function hasShopColumn($model): bool
//     {
//         $table = $model->getTable();

//         if (! array_key_exists($table, self::$shopColumnCache)) {
//             try {
//                 self::$shopColumnCache[$table] = Schema::hasColumn($table, 'shop_id');
//             } catch (\Throwable $e) {
//                 self::$shopColumnCache[$table] = false;
//             }
//         }

//         return self::$shopColumnCache[$table];
//     }

//     public static function filterQuery(Builder $query): Builder
//     {
//         $user = Auth::user();

//         if (! $user) {
//             return $query->whereRaw('1 = 0'); // guests → block
//         }

//         // ✅ Admins & Super Admins → unrestricted
//         if (in_array($user->role, ['admin', 'super_admin'])) {
//             return $query;
//         }

//         // ✅ Shop Owners → restrict by shop_id
//         if ($user->role === 'shop_owner' && $user->shop) {
//             $model = $query->getModel();

//             if (self::hasShopColumn($model)) {
//                 return $query->where('shop_id', $user->shop->id);
//             }

//             return $query->whereRaw('1 = 0'); // no shop_id column → block
//         }

//         return $query->whereRaw('1 = 0'); // others → block
//     }

//     public static function attachShopId(array $data): array
//     {
//         $user = Auth::user();

//         if (
//             $user &&
//             $user->role === 'shop_owner' &&
//             $user->shop &&
//             self::hasShopColumn(new static)
//         ) {
//             $data['shop_id'] = $user->shop->id;
//         }

//         return $data;
//     }
// }

