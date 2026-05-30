<?php
namespace App\Events;

use App\Models\Driver;
use Illuminate\Queue\SerializesModels;

class DriverLocationUpdated
{
    use SerializesModels;

    public function __construct(
        public Driver $driver,
        public float $latitude,
        public float $longitude,
    ) {}
}
