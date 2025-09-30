<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Assignment;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        // Create 15 driver–collection_point assignments
        Assignment::factory(15)->create();
    }
}
