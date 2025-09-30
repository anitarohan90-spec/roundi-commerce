<?php
namespace App\Jobs;

use App\Models\Order;
use App\Notifications\AdminDeliveryProximityNotification;
use App\Services\GoogleMapsService;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class CheckOrderProximity implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Order $order)
    {}

    public function handle(GoogleMapsService $googleMaps, WhatsAppService $whatsApp): void
    {
        // Prevent job from running if order status changed or coords are missing
        if ($this->order->status !== 'en_route' || is_null($this->order->courier_lat) || is_null($this->order->dest_lat)) {
            return;
        }

        $duration = $googleMaps->getTravelDuration(
            $this->order->courier_lat,
            $this->order->courier_lng,
            $this->order->dest_lat,
            $this->order->dest_lng
        );

        // Check if duration is ~5 minutes (300 seconds) or less
        if ($duration !== null && $duration <= 300) {
            // 1. Notify customer via WhatsApp
            $customerMessage = "Hi {$this->order->customer_name}, your Westmire Wired order is about 5 minutes away!";
            $whatsApp->sendMessage($this->order->customer_phone, $customerMessage);

            // 2. Notify admin via email
            $adminEmail = config('mail.admin_email');
            if ($adminEmail) {
                Notification::route('mail', $adminEmail)
                    ->notify(new AdminDeliveryProximityNotification($this->order));
            }

                                                            // 3. Update order status to prevent re-notification
            $this->order->update(['status' => 'arriving']); // Add 'arriving' to your enum in migration
            Log::info("Proximity alert sent for Order ID: {$this->order->id}");
        }
    }
}
