<?php

namespace App\Providers;

use App\Models\Driver;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Shop;
use App\Observers\DriverObserver;
use App\Observers\OrderObserver;
use App\Observers\CustomerObserver;
use App\Observers\ShopObserver;
use App\Services\TenantService;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;
use Filament\Http\Responses\Auth\LoginResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

        // Tell Filament to use your custom LoginResponse
        $this->app->bind(LoginResponseContract::class, LoginResponse::class);

        // Ensure we always get the same TenantService instance per request
        $this->app->singleton(TenantService::class);
    }

    /**
     * Detect the current shop from the request.
     *
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function boot(): void
    {
        // --- Model observers ---
        Order::observe(OrderObserver::class);
        Customer::observe(CustomerObserver::class);
        Driver::observe(DriverObserver::class);
        Shop::observe(ShopObserver::class);
        

        $viewPath = storage_path('framework/views');

        if (! File::exists($viewPath)) {
            File::makeDirectory($viewPath, 0755, true);
        }

        // --- Tenant detection ---
        $this->app->booted(function () {
            $tenant = app(TenantService::class);
            // $tenant->detectFromRequest($request);

            // If logged-in shop owner, attach their shop
            if (Auth::check() && Auth::user()->role == 'shop_owner') {
                $tenant->setTenant(Auth::user()->shop);
            }
        });
    }
}
