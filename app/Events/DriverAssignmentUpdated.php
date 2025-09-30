<?php

namespace App\Events;

use App\Models\Driver;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class DriverAssignmentUpdated implements ShouldBroadcastNow
{
    use SerializesModels;

    public function __construct(public Driver $driver) {}

    public function broadcastOn()
    {
        return new Channel('driver.' . $this->driver->id);
    }

    public function broadcastWith()
    {
        return [
            'driver' => [
                'id' => $this->driver->id,
                'collectionPoint' => $this->driver->collectionPoint?->only(['id','name','address','latitude','longitude']),
                'orders' => $this->driver->orders()->with('customer:id,name')->get()->map(function ($o) {
                    return [
                        'id' => $o->id,
                        'number' => $o->number,
                        'status' => $o->status,
                        'latitude' => $o->latitude,
                        'longitude' => $o->longitude,
                        'customer' => $o->customer->only(['id','name']),
                    ];
                }),
            ],
        ];
    }
}
