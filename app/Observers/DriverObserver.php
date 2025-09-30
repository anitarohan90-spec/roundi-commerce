<?php

namespace App\Observers;

use App\Models\Driver;
use App\Events\DriverDataSynced;

class DriverObserver
{
    public function saved(Driver $driver): void
    {
        event(new DriverDataSynced($driver));
    }
}
