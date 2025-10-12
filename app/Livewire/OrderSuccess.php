<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Shop;
use Livewire\Component;

class OrderSuccess extends Component
{
    public Order $order;
    /**
     * This public property will be populated by the `:shop` parameter
     * from the Blade view.
     */
    public Shop $shop;

    /**
     * The mount method receives the parameters when the component is initialized.
     */

    public function mount(Order $order, Shop $shop)
    {$this->shop = $shop;
        $this->order = $order;

    }

    public function render()
    {
        return view('livewire.order-success', [
            'order' => $this->order,
        ]);
    }
}


