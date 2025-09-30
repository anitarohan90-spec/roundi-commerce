<?php
// app/Providers/ViewServiceProvider.php
namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $shopId = \Illuminate\Support\Facades\Auth::user()?->shop_id;
            $view->with('shopId', $shopId);
        });
    }
}
