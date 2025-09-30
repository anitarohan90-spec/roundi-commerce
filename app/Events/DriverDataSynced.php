<?php

namespace App\Events;

use App\Models\Driver;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DriverDataSynced implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Driver $driver;

    public function __construct(Driver $driver)
    {
        // Ensure we load related user (if needed)
        $this->driver = $driver->load('user');
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('driver.' . $this->driver->id)];
    }

    public function broadcastAs(): string
    {
        return 'driver.data.synced';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->driver->id,
            'name' => $this->driver->user?->name,
            'email' => $this->driver->user?->email,
            'status' => $this->driver->status,
        ];
    }
}
