<?php

namespace App\Livewire\Orders;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class OrderShow extends Component
{
    public Order $order;

    public function mount(Order $order)
    {
        // Ensure the logged-in user owns this order
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $order->load('items.product');
        $this->order = $order;
    }

    public function render()
    {
        return View::make('livewire.orders.order-show')
            ->with('layout', 'layouts.app'); // use your main layout
    }



}
