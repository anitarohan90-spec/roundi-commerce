<?php

// app/Console/Commands/NotifyExpiringShops.php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Shop;
use App\Notifications\ShopExpiringSoon;

class NotifyExpiringShops extends Command
{
    protected $signature = 'shops:notify-expiring';
    protected $description = 'Notify shop owners if their shop is expiring soon';

    public function handle()
    {
        Shop::whereNotNull('expires_at')
            ->where('expires_at', '>', now()) // still active
            ->get()
            ->filter(fn ($shop) => $shop->isExpiringSoon())
            ->each(function ($shop) {
                $owner = $shop->owner;
                if ($owner) {
                    $owner->notify(new ShopExpiringSoon($shop));
                    $this->info("Notified owner of shop: {$shop->name}");
                }
            });

        return Command::SUCCESS;
    }
}
