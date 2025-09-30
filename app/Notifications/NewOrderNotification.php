<?php
namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Order $order)
    {}

    public function via($notifiable)
    {return ['mail'];}

    public function toMail($notifiable)
    {

        $o = $this->order;
        $c = $o->customer;

        return (new MailMessage)

            ->subject('New Order ' . $o->number)

            ->greeting('New order received')

            ->line("Customer: {$c->name} ({$c->phone}, {$c->email}) — Area: {$c->area}")

            ->line("Total: Ksh " . $o->total)

            ->action('Open in Admin', url('/admin/orders/' . $o->id));

    }
}
