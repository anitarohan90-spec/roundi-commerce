<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductUpdated implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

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
