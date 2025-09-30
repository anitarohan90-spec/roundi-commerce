<?php
namespace Database\Seeders;

use App\Models\CollectionPoint;
use Illuminate\Database\Seeder;

class CollectionPointSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CollectionPoint::create(['name' => 'Main Store', 'address' => 'CBD Nairobi']);
        CollectionPoint::create(['name' => 'Warehouse A', 'address' => 'Westlands, Nairobi']);
        CollectionPoint::create(['name' => 'Warehouse B', 'address' => 'Kilimani, Nairobi']);
        CollectionPoint::create(['name' => 'Warehouse C', 'address' => 'Kilimani, Nairobi']);
    }
}
