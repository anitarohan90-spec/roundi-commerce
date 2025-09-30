<?php

namespace Database\Seeders;

use App\Models\CollectionPoint;
use Illuminate\Database\Seeder;
use App\Models\User;

class DriverSeeder extends Seeder
{
   

    public function run(): void
    {
        // Ensure we have at least 1 collection point with orders
        $cp = CollectionPoint::factory()->withOrders(2)->create([
            'name' => 'Default Collection Point',
        ]);

        // Demo driver with linked user
        User::factory()->driver()->create([
            'name'  => 'John Doe',
            'email' => 'johndoe@example.com',
        ]);

        // 5 random drivers
        User::factory()->count(5)->driver()->create();

        // Attach John Doe’s driver to collection point orders
        $cp->orders()->each(function ($order) use ($cp) {
            $cp->orders()->syncWithoutDetaching([$order->id]);
        });
    }
}
