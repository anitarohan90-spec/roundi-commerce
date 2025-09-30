<?php
namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminDeliveryProximityNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order)
    {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Delivery Alert: Order #{$this->order->id} is 5 minutes away")
            ->line("The courier for Order #{$this->order->id} is approximately 5 minutes away from the customer's location.")
            ->line("Customer: {$this->order->customer_name}")
            ->line("Location: {$this->order->area}")
            ->action('View Order in Filament', url('/admin/orders/' . $this->order->id));
    }
}
