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

        foreach ($shops as $ownerName => [$shopName, $logoPath]) {
            $owner = User::where('name', $ownerName)
                ->where('role', User::ROLE_SHOP_OWNER)
                ->first();

            if (! $owner) {
                $this->command->warn("⚠️ Skipping shop {$shopName} — owner {$ownerName} not found.");
                continue;
            }

            $slug = Str::slug($shopName);

            $shop = Shop::updateOrCreate(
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
                    'is_active' => true,
                ]
            );

            $this->command->info("✅ Created or updated shop: {$shop->name} ({$shop->domain})");
        }

        if (Shop::count() === 0) {
            $this->command->error('❌ No shops were created. Ensure ShopOwnerSeeder ran first.');
        }
    }
}
