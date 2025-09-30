<?php 
namespace App\Http\Middleware;

use App\Services\TenantService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Contracts\Auth\Guard;

class IdentifyTenant
{
    public function __construct(protected TenantService $tenant) {}

    /**
     * Handle the incoming request and detect tenant.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // ✅ Detect tenant only here
        $this->tenant->detectFromRequest($request);

        return $next($request);
    }
}

