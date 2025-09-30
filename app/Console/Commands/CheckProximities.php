<?php
namespace App\Console\Commands;

use App\Jobs\CheckOrderProximity;
use App\Models\Order;
use Illuminate\Console\Command;

class CheckProximities extends Command
{
    protected $signature   = 'app:check-proximities';
    protected $description = 'Dispatch jobs to check proximity for all "en_route" orders.';

    public function handle()
    {
        $orders = Order::where('status', 'en_route')->whereNotNull(['courier_lat', 'dest_lat'])->get();

        foreach ($orders as $order) {
            CheckOrderProximity::dispatch($order);
        }

        $this->info("Dispatched proximity checks for {$orders->count()} orders.");
    }
}
