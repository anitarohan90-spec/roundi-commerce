<?php

namespace App\Events;

use App\Models\Driver;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DriverDataSynced
{
    use Dispatchable, SerializesModels;

    public Driver $driver;

    public function __construct(Driver $driver)
    {
        // Ensure we load related user (if needed)
        $this->driver = $driver->load('user');
    }
}
