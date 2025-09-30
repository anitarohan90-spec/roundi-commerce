<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class CartUpdated implements ShouldBroadcast
{
    use SerializesModels;

    public function __construct(
        public string $ownerId,
        public string $ownerType // 'user' or 'guest'
    ) {}

    public function broadcastOn(): Channel
    {
        return new Channel("cart.{$this->ownerType}.{$this->ownerId}");
    }

    public function broadcastAs(): string
    {
       return 'cart.updated';
    }
}


