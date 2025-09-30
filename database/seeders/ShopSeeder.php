<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Shop;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $shops = [
            'Alice Mwangi'  => ["Alice's Mini Mart", 'logos/alice.png'],
            'James Kariuki' => ["Kariuki Electronics", 'logos/kariuki.jpg'],
            'Mary Atieno'   => ["Atieno Fashion House", 'logos/atieno.jpg'],
            'Peter Otieno'  => ["Otieno Fresh Produce", 'logos/otieno.svg'],
        ];

        $baseDomain = config('app.shop_domain', 'roundi.com');
        // 👆 configurable in config/app.php or .env: SHOP_BASE_DOMAIN=roundi.com

        foreach ($shops as $ownerName => [$shopName, $logoPath]) {
            $owner = User::where('name', $ownerName)
                ->where('role', User::ROLE_SHOP_OWNER)
                ->first();

            if (! $owner) {
                continue;
            }

            $slug = Str::slug($shopName);

            Shop::firstOrCreate(
                ['owner_id' => $owner->id],
                [
                    'name'      => $shopName,
                    'slug'      => $slug,
                    'logo'      => $logoPath,
                    'address'   => 'Nairobi, Kenya',
                    'phone'     => $owner->phone,
                    'domain'    => app()->environment('local')
                        ? "{$slug}.test"
                        : "{$slug}.{$baseDomain}",
                    'subdomain' => app()->environment('local')
                        ? null
                        : "{$slug}.{$baseDomain}",
                    'is_active' => true,
                ]
            );
        }
    }
}
