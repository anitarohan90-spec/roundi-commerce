<?php
namespace App\Events;

use App\Models\Driver;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class DriverLocationUpdated implements ShouldBroadcast
{
    use SerializesModels;

    public function __construct(
        public Driver $driver,
        public float $latitude,
        public float $longitude,
    ) {}

    public function broadcastOn(): Channel
    {
        return new Channel('drivers');
    }

    public function broadcastAs(): string
    {
        return 'DriverLocationUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'id'        => $this->driver->id,
            'latitude'  => $this->latitude,
            'longitude' => $this->longitude,
        ];
    }
}
