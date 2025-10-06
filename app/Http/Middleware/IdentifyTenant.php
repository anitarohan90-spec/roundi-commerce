<?php

namespace App\Http\Middleware;

use App\Services\TenantService;
use Closure;
use Filament\Facades\Filament; // ✅ Import the Filament facade
use Illuminate\Http\Request;

class IdentifyTenant
{
    // public function __construct(protected TenantService $tenantService) {}

    // public function handle(Request $request, Closure $next)
    // {
    //     // This part already works correctly
    //     $this->tenantService->detectFromRequest($request);

    //     // Get the tenant that was just detected
    //     $shop = $this->tenantService->getTenant();

    //     if ($shop) {
    //         // ✅ ADD THIS LINE to inform Filament's native system
    //         Filament::setTenant($shop);
    //     }

    //     return $next($request);
    // }
}

