<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public array $product;


    public function __construct(Product $product)
    {
        $this->product = [
            'id' => $product->id,
            'name' => $product->name,
            'image_url' => $product->image_url,
        ];
    }

    public function broadcastOn(): array
    {
        return [new Channel('products')];
    }
}
