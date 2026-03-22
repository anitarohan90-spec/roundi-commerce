<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Driver;
use App\Models\CollectionPoint;
use App\Models\Shop;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $shops = Shop::all();
        
        foreach ($shops as $shop) {
            // Get drivers and collection points for this shop
            $drivers = Driver::where('shop_id', $shop->id)->get();
            $collectionPoints = CollectionPoint::where('shop_id', $shop->id)->get();
            
            if ($drivers->isEmpty() || $collectionPoints->isEmpty()) {
                continue;
            }

            // Create assignments for each driver to different collection points
            foreach ($drivers as $driver) {
                // Assign each driver to 1-2 collection points
                $assignedPoints = $collectionPoints->random(min(2, $collectionPoints->count()));
                
                if ($assignedPoints instanceof \Illuminate\Database\Eloquent\Collection) {
                    $assignedPoints = $assignedPoints->all();
                } elseif (!is_array($assignedPoints)) {
                    $assignedPoints = [$assignedPoints];
                }
                
                foreach ($assignedPoints as $collectionPoint) {
                    Assignment::updateOrCreate(
                        [
                            'driver_id' => $driver->id,
                            'collection_point_id' => $collectionPoint->id,
                        ],
                        [
                            'shop_id' => $shop->id,
                        ]
                    );
                }
            }
        }
    }
}
