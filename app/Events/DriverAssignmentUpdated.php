<?php

namespace App\Events;

use App\Models\Driver;
use Illuminate\Queue\SerializesModels;

class DriverAssignmentUpdated
{
    use SerializesModels;

    public function __construct(public Driver $driver) {}
}
