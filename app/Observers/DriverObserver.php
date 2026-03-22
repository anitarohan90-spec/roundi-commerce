<?php

namespace App\Observers;

use App\Models\Driver;
use App\Events\DriverDataSynced;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class DriverObserver
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function created(Driver $driver): void
    {
        // Notify shop owner about new driver registration
        $this->notificationService->notifyNewDriver($driver);
        
        // Keep existing event for backward compatibility
        event(new DriverDataSynced($driver));
    }

    public function updated(Driver $driver): void
    {
        // Notify if driver status changes (online/offline)
        if ($driver->wasChanged('is_online')) {
            $status = $driver->is_online ? 'online' : 'offline';
            Log::info("Driver {$driver->name} is now {$status}");
        }
        
        // Keep existing event for backward compatibility
        event(new DriverDataSynced($driver));
    }
}
