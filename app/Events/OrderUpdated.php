<?php
namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Order $order;

    /**
     * Create a new event instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * The channel to broadcast on.
     */
    public function broadcastOn(): Channel
    {
        // Private channel for order updates
        return new PrivateChannel('orders.' . $this->order->id);
    }

    /**
     * Event name for frontend
     */
    public function broadcastAs(): string
    {
        return 'OrderUpdated';
    }

    /**
     * Data sent to frontend
     */
    public function broadcastWith(): array
    {
        return [
            'id'         => $this->order->id,
            'status'     => $this->order->status,
            'driver_lat' => $this->order->driver_lat,
            'driver_lng' => $this->order->driver_lng,
            'updated_at' => $this->order->updated_at->toDateTimeString(),
        ];
    }
}
