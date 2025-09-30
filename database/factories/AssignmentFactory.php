<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\CollectionPoint;
use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssignmentFactory extends Factory
{
    protected $model = Assignment::class;

    public function definition(): array
    {
        return [
            'driver_id'           => Driver::factory(), // ✅ always valid driver
            'collection_point_id' => CollectionPoint::factory(),
        ];
    }
}
