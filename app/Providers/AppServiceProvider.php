<?php

namespace App\Providers;

use App\Models\{Driver, Order, Customer, Shop};
use App\Observers\{DriverObserver, OrderObserver, CustomerObserver, ShopObserver};
use App\Services\TenantService;
use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;
use Filament\Http\Responses\Auth\LoginResponse;
use Illuminate\Support\Facades\{Auth, File};
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // app/Providers/AppServiceProvider.php
        // Use custom Filament login response
        $this->app->bind(LoginResponseContract::class, LoginResponse::class);



        $this->app->singleton(TenantService::class);
        $this->app->singleton(\App\Services\CartService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {


        $this->registerObservers();
        $this->ensureCachePaths();

        // Handle tenant detection after the app is booted
        $this->app->booted(function () {
            $tenant = app(TenantService::class);

            if (Auth::check() && Auth::user()->role === 'shop_owner') {
                $tenant->getTenant();
            }
        });
    }

    /**
     * Register model observers.
     */
    protected function registerObservers(): void
    {
        Order::observe(OrderObserver::class);
        Customer::observe(CustomerObserver::class);
        Driver::observe(DriverObserver::class);
        Shop::observe(ShopObserver::class);
    }

    /**
     * Ensure required cache and storage paths exist.
     */
    protected function ensureCachePaths(): void
    {
        $paths = [
            storage_path('framework/cache'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            base_path('bootstrap/cache'),
        ];

        foreach ($paths as $path) {
            if (! File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }
        }
    }
}
