<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Shop;
use App\Models\User;

$shop = Shop::first();
if ($shop) {
    echo "shop: {$shop->id} {$shop->name} {$shop->slug} owner_id={$shop->owner_id}\n";
} else {
    echo "no shops\n";
}
$user = User::where('role', 'shop_owner')->first();
if ($user) {
    echo "user: {$user->id} {$user->email} role={$user->role}\n";
    echo "ownedShop=" . ($user->ownedShop ? $user->ownedShop->slug : 'null') . "\n";
    echo "shops count=" . $user->shops()->count() . "\n";
    foreach ($user->shops as $shop) {
        echo "shop: {$shop->id} {$shop->slug} owner_id={$shop->owner_id}\n";
    }
} else {
    echo "no shop owner user\n";
}
