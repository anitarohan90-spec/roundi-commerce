<?php

namespace App\Observers;

use App\Models\CollectionPoint;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class CollectionPointObserver
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function created(CollectionPoint $collectionPoint): void
    {
        // Notify shop owner about new collection point
        $this->notificationService->notifyNewCollectionPoint($collectionPoint);
    }
}
