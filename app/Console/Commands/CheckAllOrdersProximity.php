<?php
namespace App\Console\Commands;

use App\Jobs\CheckOrderProximity;
use App\Models\Order;
use Illuminate\Console\Command;

class CheckAllOrdersProximity extends Command
{
    protected $signature   = 'orders:check-proximity';
    protected $description = 'Dispatch jobs to check proximity for all en-route orders';

    public function handle()
    {
        $orders = Order::where('status', 'en_route')->get();

        foreach ($orders as $order) {
            CheckOrderProximity::dispatch($order);
        }

        $this->info("Dispatched proximity checks for {$orders->count()} orders.");
    }
}
