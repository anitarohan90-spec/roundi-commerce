<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductUpdated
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
}
