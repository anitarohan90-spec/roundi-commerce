<?php

namespace Database\Seeders;

use App\Models\CollectionPoint;
use App\Models\Driver;
use App\Models\Shop;
use Illuminate\Database\Seeder;
use App\Models\User;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        $shops = Shop::all();
        
        foreach ($shops as $shop) {
            // Get collection points for this shop
            $collectionPoints = CollectionPoint::where('shop_id', $shop->id)->get();
            
            if ($collectionPoints->isEmpty()) {
                continue;
            }

            // Create driver users for this shop
            $driverUsers = [
                [
                    'name' => $shop->name . ' Driver 1',
                    'email' => 'driver1-' . $shop->domain,
                    'phone' => '+254 723-555-' . str_pad(($shop->id * 10) + 1, 3, '0', STR_PAD_LEFT),
                    'role' => User::ROLE_DRIVER,
                    'latitude' => -1.2921 + (rand(0, 100) / 10000),
                    'longitude' => 36.8219 + (rand(0, 100) / 10000),
                    'license_number' => 'DL-' . $shop->id . '-001',
                    'vehicle_type' => 'motorcycle',
                    'vehicle_plate' => $shop->domain . '-001',
                ],
                [
                    'name' => $shop->name . ' Driver 2',
                    'email' => 'driver2-' . $shop->domain,
                    'phone' => '+254 723-555-' . str_pad(($shop->id * 10) + 2, 3, '0', STR_PAD_LEFT),
                    'role' => User::ROLE_DRIVER,
                    'latitude' => -1.2921 + (rand(0, 200) / 10000),
                    'longitude' => 36.8219 + (rand(0, 200) / 10000),
                    'license_number' => 'DL-' . $shop->id . '-002',
                    'vehicle_type' => 'van',
                    'vehicle_plate' => $shop->domain . '-002',
                ],
            ];

            foreach ($driverUsers as $driverData) {
                $user = User::updateOrCreate(
                    ['email' => $driverData['email']],
                    [
                        'name' => $driverData['name'],
                        'phone' => $driverData['phone'],
                        'role' => $driverData['role'],
                        'password' => bcrypt('password'),
                        'email_verified_at' => now(),
                    ]
                );

                // Create driver record
                Driver::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'license_number' => $driverData['license_number'],
                        'vehicle_type' => $driverData['vehicle_type'],
                        'vehicle_plate' => $driverData['vehicle_plate'],
                        'collection_point_id' => $collectionPoints->random()->id,
                        'latitude' => $driverData['latitude'],
                        'longitude' => $driverData['longitude'],
                        'address' => 'Driver Address for ' . $shop->name,
                        'is_online' => true,
                        'shop_id' => $shop->id,
                    ]
                );
            }
        }
    }
}
