<?php
namespace App\Jobs;

use App\Mail\FiveMinAlertMail;
use App\Models\Order;
use App\Services\GoogleMapsService;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class CheckEtaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(GoogleMapsService $maps, WhatsAppService $wa): void
    {
        Order::whereIn('status', ['dispatching', 'enroute'])
            ->whereNull('five_min_alert_sent_at')
            ->whereNotNull('driver_lat')
            ->whereNotNull('driver_lng')
            ->whereNotNull('delivery_lat')
            ->whereNotNull('delivery_lng')
            ->chunkById(50, function ($orders) use ($maps, $wa) {
                foreach ($orders as $order) {
                    $eta = $maps->etaInMinutes(
                        $order->driver_lat,
                        $order->driver_lng,
                        $order->delivery_lat,
                        $order->delivery_lng
                    );

                    $updateData = ['eta_checked_at' => now()];

                    if (! is_null($eta) && $eta <= 5) {
                        $msg = "Hi {$order->customer->name}, your order {$order->number} is about 5 minutes away. See you soon!";

                        if ($order->customer->phone) {
                            $wa->sendMessage($order->customer->phone, $msg);
                        }

                        Mail::to(config('mail.admin_address', env('ADMIN_EMAIL')))
                            ->send(new FiveMinAlertMail($order));

                        $updateData['five_min_alert_sent_at'] = now();
                    }

                    $order->update($updateData);
                }
            });
    }
}
