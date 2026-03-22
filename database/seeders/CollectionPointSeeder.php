<?php
namespace Database\Seeders;

use App\Models\CollectionPoint;
use App\Models\Shop;
use Illuminate\Database\Seeder;

class CollectionPointSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shops = Shop::all();
        
        foreach ($shops as $shop) {
            CollectionPoint::create([
                'name' => $shop->name . ' - Main Store',
                'address' => 'Main Branch, ' . $shop->domain,
                'latitude' => -1.2921 + (rand(0, 100) / 10000),
                'longitude' => 36.8219 + (rand(0, 100) / 10000),
                'shop_id' => $shop->id,
            ]);

            CollectionPoint::create([
                'name' => $shop->name . ' - Warehouse A',
                'address' => 'Westlands, ' . $shop->domain,
                'latitude' => -1.2921 + (rand(0, 200) / 10000),
                'longitude' => 36.8219 + (rand(0, 200) / 10000),
                'shop_id' => $shop->id,
            ]);

            CollectionPoint::create([
                'name' => $shop->name . ' - Pickup Point',
                'address' => 'Kilimani, ' . $shop->domain,
                'latitude' => -1.2921 + (rand(0, 300) / 10000),
                'longitude' => 36.8219 + (rand(0, 300) / 10000),
                'shop_id' => $shop->id,
            ]);
        }
    }
}
