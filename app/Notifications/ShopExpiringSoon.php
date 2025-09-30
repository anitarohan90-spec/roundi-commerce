<?php
// app/Notifications/ShopExpiringSoon.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Shop;

class ShopExpiringSoon extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Shop $shop) {}

    public function via($notifiable)
    {
        return ['mail', 'database']; // store in DB too
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("Your shop {$this->shop->name} is expiring soon")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your shop **{$this->shop->name}** will expire on **{$this->shop->expires_at->format('M d, Y')}**.")
            ->line("Please renew your subscription to avoid interruption.")
            ->action('Renew Now', url("/billing/renew/{$this->shop->id}"))
            ->line('Thank you for using our platform!');
    }

    public function toArray($notifiable)
    {
        return [
            'shop_id' => $this->shop->id,
            'expires_at' => $this->shop->expires_at,
        ];
    }
}
